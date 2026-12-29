@php

    use Juksgraphic\BladeComponents\Components\Forms\Textarea;
    use Juksgraphic\BladeComponents\Components\Forms\TextareaStyles;

    $textarea = new Textarea([
        'label'         => $label ?? '',
        'name'          => $name ?? 'content',
        'model'         => $model ?? 'formData',
        'required'      => $required ?? false,
        'useQuill'      => $useQuill ?? null,
        'isSimple'      => $isSimple ?? false,
        'output'        => $output ?? 'delta',
        'placeholder'   => $placeholder ?? 'Enter your text here...',
        'rows'          => $rows ?? 4,
        'class'         => $class ?? '',
        'uploadUrl'     => $uploadUrl ?? '',
        'uploadField'   => $uploadField ?? 'image',
        'maxImageSize'  => $maxImageSize ?? null,
        'imageTypes'    => $imageTypes ?? null,
        'uploadHeaders' => $uploadHeaders ?? [],
    ]);

    $styles = new TextareaStyles($textarea);
@endphp

<!-- Root textarea field container -->
<div class="{{ $styles->wrapper() }}">

    <!-- Optional field label -->
    @if ($textarea->hasLabel())
        <label for="{{ $textarea->name() }}" class="{{ $styles->label() }}">
            {{ $textarea->label() }}
            @if ($textarea->isRequired())
                <span class="{{ $styles->requiredMarker() }}">*</span>
            @endif
        </label>
    @endif

    <!-- Alpine.js wrapper for plain textarea or Quill editor -->
    <div class="w-full flex flex-col gap-1" x-data="{
        useQuill: {{ $textarea->usesQuill() ? 'true' : 'false' }},
        htmlOutput: {{ $textarea->outputsHtml() ? 'true' : 'false' }},
        toolbarOptions: {{ $textarea->encodeJson($textarea->toolbar()) }},
        upload: {{ $textarea->encodeJson($textarea->uploadConfig()) }},
        uploading: 0,
        uploadError: '',
        pendingImages: [],

        get fieldValue() {
            return {!! $textarea->modelProperty() !!};
        },

        set fieldValue(newValue) {
            {!! $textarea->modelProperty() !!} = newValue;
        },

        get quillEditor() {
            return this.$refs.editor?.__quill;
        },

        looksLikeHtml(text) {
            return /<[a-z][\s\S]*>/i.test(text);
        },

        parseJsonSafely(text) {
            try {
                return JSON.parse(text);
            } catch {
                return null;
            }
        },

        convertHtmlToDelta(html) {
            return Quill.version.startsWith('1') ?
                this.quillEditor.clipboard.convert(html) :
                this.quillEditor.clipboard.convert({ html });
        },

        convertToDelta(rawValue) {
            if (!rawValue) return null;
            if (rawValue.ops) return rawValue;

            const parsedDelta = this.parseJsonSafely(rawValue);
            if (parsedDelta?.ops) return parsedDelta;

            if (this.looksLikeHtml(rawValue)) return this.convertHtmlToDelta(rawValue);

            return { ops: [{ insert: rawValue + '\n' }] };
        },

        fillEditor() {
            const initialDelta = this.convertToDelta(this.fieldValue);
            if (initialDelta) this.quillEditor.setContents(initialDelta, 'silent');
        },

        saveToModel() {
            const isEditorFilled = this.quillEditor.getLength() > 1;
            if (this.htmlOutput) {
                this.fieldValue = isEditorFilled ? this.editorHtml() : '';
                return;
            }
            this.fieldValue = isEditorFilled ? { ops: this.quillEditor.getContents().ops } : '';
        },

        // Value of the hidden input: HTML as is, Delta as JSON
        serializedValue() {
            if (!this.fieldValue) return '';
            return this.htmlOutput ? this.fieldValue : JSON.stringify(this.fieldValue);
        },

        // Clean HTML: Quill 2 keeps every list in an <ol>, with the type on each <li>
        editorHtml() {
            const root = this.quillEditor.root.cloneNode(true);
            root.querySelectorAll('.ql-ui').forEach((node) => node.remove());

            root.querySelectorAll('ol').forEach((source) => {
                const items = Array.from(source.children);
                if (!items.some((item) => item.dataset.list)) return;

                let list = null;
                items.forEach((item) => {
                    const type = item.dataset.list;
                    const tag = type === 'ordered' ? 'OL' : 'UL';
                    if (list?.tagName !== tag) {
                        list = document.createElement(tag);
                        source.before(list);
                    }
                    // Check lists keep their attribute: HTML has no tag for them
                    if (type === 'ordered' || type === 'bullet') item.removeAttribute('data-list');
                    list.append(item);
                });
                source.remove();
            });

            return root.innerHTML;
        },

        // Image upload: toolbar button, drop, paste, pasted HTML

        editorModules() {
            if (!this.upload) return { toolbar: this.toolbarOptions };

            return {
                toolbar: {
                    container: this.toolbarOptions,
                    handlers: { image: () => this.pickImages() },
                },
                uploader: {
                    mimetypes: this.upload.types,
                    handler: (range, files) => this.uploadFiles(range, files),
                },
            };
        },

        pickImages() {
            const input = document.createElement('input');
            input.type = 'file';
            input.accept = this.upload.types.join(',');
            input.multiple = true;
            input.addEventListener('change', () => {
                this.uploadFiles(this.quillEditor.getSelection(true), Array.from(input.files || []));
            });
            input.click();
        },

        async uploadFiles(range, files) {
            let index = range ? range.index : this.quillEditor.getLength() - 1;

            for (const file of files) {
                const url = await this.sendImage(file);
                if (!url) continue;

                this.quillEditor.insertEmbed(index, 'image', url, 'user');
                index += 1;
            }

            this.quillEditor.setSelection(index, 0, 'silent');
        },

        async sendImage(file) {
            if (!this.upload.types.includes(file.type)) {
                this.uploadError = `${file.name || 'This file'}: image type not allowed.`;
                return null;
            }

            if (this.upload.maxSize > 0 && file.size > this.upload.maxSize) {
                const size = this.upload.maxSize;
                const limit = size >= 1048576 ? `${(size / 1048576).toFixed(1)} MB` : `${Math.round(size / 1024)} KB`;
                this.uploadError = `${file.name || 'This image'} is larger than ${limit}.`;
                return null;
            }

            const body = new FormData();
            body.append(this.upload.field, file, file.name || 'image');

            this.uploading += 1;
            this.uploadError = '';

            try {
                const response = await fetch(this.upload.url, {
                    method: 'POST',
                    body,
                    credentials: 'same-origin',
                    headers: { Accept: 'application/json', ...this.upload.headers },
                });
                const data = await response.json().catch(() => ({}));

                if (!response.ok || typeof data.url !== 'string') {
                    throw new Error(data.error || data.message || `Upload failed (${response.status}).`);
                }

                return data.url;
            } catch (error) {
                this.uploadError = error.message || 'Upload failed.';
                return null;
            } finally {
                this.uploading -= 1;
            }
        },

        findImage(source) {
            let index = 0;

            for (const op of this.quillEditor.getContents().ops) {
                if (typeof op.insert === 'string') {
                    index += op.insert.length;
                    continue;
                }
                if (op.insert?.image === source) return index;
                index += 1;
            }

            return -1;
        },

        dataUriToFile(dataUri) {
            const [meta, encoded] = dataUri.split(',');
            const type = (meta.match(/^data:([^;]+)/) || [])[1] || 'image/png';
            const binary = atob(encoded || '');
            const bytes = new Uint8Array(binary.length);

            for (let i = 0; i < binary.length; i++) bytes[i] = binary.charCodeAt(i);

            return new File([bytes], 'pasted-image.' + (type.split('/')[1] || 'png'), { type });
        },

        async replaceInlineImages() {
            const sources = this.quillEditor.getContents().ops
                .map((op) => op.insert?.image)
                .filter((src) => typeof src === 'string' && src.startsWith('data:image/') && src.includes(';base64,'))
                .filter((src) => !this.pendingImages.includes(src));

            for (const source of sources) {
                this.pendingImages.push(source);

                const url = await this.sendImage(this.dataUriToFile(source));
                const index = this.findImage(source);

                // Never keep base64: swap for the URL, or drop on failure
                if (index !== -1) {
                    this.quillEditor.deleteText(index, 1, 'api');
                    if (url) this.quillEditor.insertEmbed(index, 'image', url, 'api');
                }

                this.pendingImages.splice(this.pendingImages.indexOf(source), 1);
            }
        },

        mountEditor() {
            const editorElement = this.$refs.editor;
            if (editorElement.__quill) return;

            editorElement.__quill = new Quill(editorElement, {
                theme: 'snow',
                modules: this.editorModules(),
            });

            // Keep Quill out of Alpine reactivity (proxies break selections)
            Object.defineProperty(editorElement.__quill, '__v_skip', { value: true });

            this.fillEditor();
            this.saveToModel();

            this.quillEditor.on('text-change', (delta, oldDelta, source) => {
                if (source === 'silent') return;
                this.saveToModel();
                if (this.upload && source === 'user') this.replaceInlineImages();
            });
        },

        init() {
            if (this.useQuill) this.$nextTick(() => this.mountEditor());
        }
    }">

        <!-- Quill rich-text editor mode -->
        @if ($textarea->usesQuill())
            <div class="{{ $styles->quillFrame() }}">
                <div x-ref="editor" class="{{ $styles->quillSurface() }}"></div>
            </div>

            <!-- Image upload feedback (:hidden, not x-show: fast toggles race) -->
            @if ($textarea->uploadsImages())
                <p hidden :hidden="uploading === 0" class="{{ $styles->uploadStatus() }}" aria-live="polite">
                    Uploading image...
                </p>
                <p hidden :hidden="!uploadError" x-text="uploadError" class="{{ $styles->uploadError() }}" role="alert"></p>
            @endif

            <!-- Hidden input for classic form submission: Quill Delta JSON, or HTML with output 'html' -->
            <input type="hidden" name="{{ $textarea->name() }}" :value="serializedValue()">

            <!-- Standard plain textarea mode -->
        @else
            <textarea id="{{ $textarea->name() }}" name="{{ $textarea->name() }}" rows="{{ $textarea->rows() }}"
                placeholder="{{ $textarea->placeholder() }}" x-model="fieldValue" class="{{ $styles->control() }}"
                {{ $textarea->isRequired() ? 'required' : '' }}></textarea>
        @endif

    </div>

</div>
