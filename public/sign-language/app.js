let dictionary = {};

async function loadDictionary() {

    try {

        const response = await fetch(dictionaryUrl);

        if (!response.ok) {
            throw new Error(
                `HTTP ${response.status}`
            );
        }

        dictionary = await response.json();

        console.log(
            `Loaded ${Object.keys(dictionary).length} SiGML words`
        );

    } catch (error) {

        console.error(
            "Failed to load SiGML dictionary:",
            error
        );
    }
}

async function initApp() {

    document.getElementById("status").textContent =
        "جارٍ تحميل قاموس لغة الإشارة...";

    await loadDictionary();

    initAvatar();
}

function normalizeArabic(text) {
    return text
        // إزالة التشكيل والتطويل فقط
        .replace(/[\u064B-\u065F\u0670\u0640]/g, "")

        // توحيد أشكال الألف
        // .replace(/[إأآٱ]/g, "ا")

        // توحيد الألف المقصورة
        .replace(/ى/g, "ي")

        // علامات الترقيم
        .replace(/[،؛:!?؟.,]/g, " ")

        .replace(/\s+/g, " ")

        .trim();
}


function initAvatar() {
    try {
        CWASA.init({
            useClientConfig: true,

            avSettings: {
                avList: [
                    "anna",
                    "marc",
                    "francoise"
                ],

                initAv: "marc",

                initCamera: [
                    0.00,
                    0.53,
                    2.06,
                    -12.50,
                    18.00,
                    30.00,
                    -1.00,
                    -1.00
                ],

                initSpeed: 0
            }
        });

        CWASA.ready.then(() => {
            document.getElementById("status").textContent =
                "الـ Avatar جاهز.";
        }).catch(err => {
            document.getElementById("status").textContent =
                "تعذر تحميل الـ Avatar: " + err;
        });

    } catch (e) {
        document.getElementById("status").textContent =
            "تعذر تشغيل CWASA: " + e.message;
    }
}


function playWord(word) {

    return new Promise((resolve) => {

        const url = dictionary[word];

        if (!url) {
            resolve(false);
            return;
        }

        console.log("Playing:", word);
        console.log("SiGML:", url);

        try {

            CWASA.playSiGMLURL(url, 0);

            setTimeout(() => {
                resolve(true);
            }, 1300);

        } catch (e) {

            console.error("CWASA Error:", e);

            resolve(false);
        }
    });
}


async function translate() {

    const raw = document.getElementById("text").value;

    const text = normalizeArabic(raw);

    // أولاً: ابحث عن الجملة كاملة
    if (dictionary[text]) {

        document.getElementById("debug").textContent =
            JSON.stringify({
                type: "sentence",
                sentence: text,
                file: dictionary[text]
            }, null, 2);

        document.getElementById("status").textContent =
            "جارٍ تشغيل الجملة...";

        await playWord(text);

        document.getElementById("status").textContent =
            "تم تشغيل الجملة.";

        return;
    }

    // لو مفيش جملة كاملة، نرجع للكلمات
    const words = text
        .split(/\s+/)
        .filter(Boolean);

    const found = [];
    const missing = [];

    for (const word of words) {

        if (dictionary[word]) {
            found.push(word);
        } else {
            missing.push(word);
        }
    }

    document.getElementById("debug").textContent =
        JSON.stringify({
            type: "words",
            words,
            found,
            missing
        }, null, 2);

    if (!found.length) {

        document.getElementById("status").textContent =
            "لا توجد كلمات أو جملة لها إشارات.";

        return;
    }

    document.getElementById("status").textContent =
        "جارٍ تشغيل الإشارات...";

    for (const word of found) {

        await playWord(word);

        await new Promise(resolve =>
            setTimeout(resolve, 1300)
        );
    }

    document.getElementById("status").textContent =
        missing.length
            ? "تم تشغيل المتاح. كلمات تحتاج إلى إضافة إشارات: " +
              missing.join("، ")
            : "تم تشغيل الجملة.";
}


document
    .getElementById("translateBtn")
    .addEventListener("click", translate);


document
    .getElementById("stopBtn")
    .addEventListener("click", () => {

        CWASA.stopSiGML(0);

        document.getElementById("status").textContent =
            "تم إيقاف الـ Avatar.";
    });