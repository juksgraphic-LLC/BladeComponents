import "../css/app.css";
import htmx from "htmx.org";
import Swiper from "swiper";
import {
    Autoplay,
    EffectFade,
    EffectCoverflow,
    EffectCards,
    EffectCreative,
} from "swiper/modules";
import ApexCharts from "apexcharts";
import Alpine from "alpinejs";
import collapse from "@alpinejs/collapse";
import persist from "@alpinejs/persist";
import intersect from "@alpinejs/intersect";
import resize from "@alpinejs/resize";
import { createHighlighterCore } from "shiki/core";
import { createJavaScriptRegexEngine } from "shiki/engine/javascript";
import Quill from 'quill';


window.Quill = Quill;
window.htmx = htmx;
window.Alpine = Alpine;
window.ApexCharts = ApexCharts;
window.Swiper = Swiper;


Swiper.use([
    Autoplay,
    EffectFade,
    EffectCoverflow,
    EffectCards,
    EffectCreative,
]);

/**
- CODE COLORATION 
 */
let highlighterPromise = null;

const getHighlighter = () => {
    if (!highlighterPromise) {
        highlighterPromise = createHighlighterCore({
            themes: [import("@shikijs/themes/github-dark")],
            langs:  [import("@shikijs/langs/blade")],
            engine: createJavaScriptRegexEngine(),
        }).catch((error) => {
            highlighterPromise = null; // allow a retry if loading failed
            throw error;
        });
    }

    return highlighterPromise;
};

window.highlight = async (code, lang = "blade") => {
    const highlighter = await getHighlighter();

    return highlighter.codeToHtml(code, { lang, theme: "github-dark" });
};

Alpine.plugin(collapse);
Alpine.plugin(persist);
Alpine.plugin(intersect);
Alpine.plugin(resize);
Alpine.start();