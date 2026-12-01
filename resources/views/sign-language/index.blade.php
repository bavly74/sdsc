<!doctype html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="utf-8">

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>جامعة عين شمس | مترجم لغة الإشارة</title>

    <link
        rel="stylesheet"
        href="https://vhg.cmp.uea.ac.uk/tech/jas/vhg2026/cwa/cwasa.css"
    >

    <link
        rel="stylesheet"
        href="{{ asset('sign-language/style.css') }}"
    >

    <script src="https://vhg.cmp.uea.ac.uk/tech/jas/vhg2026/cwa/allcsa.js"></script>
</head>

<body onload="initApp()">

<div class="page">

    <header class="hero">
        <div>
            <h1>🤟 مترجم لغة الإشارة</h1>

            <p>
                جامعة عين شمس — مترجم لغة الإشارة
            </p>
        </div>
    </header>


    <section class="grid">

        <div class="card">

            <h2>النص العربي</h2>

            <textarea id="text">
مرحبا بكم في جامعة عين شمس
            </textarea>

            <div class="actions">

                <button id="translateBtn">
                    🤟 ترجمة وتشغيل
                </button>

                <button id="stopBtn" class="secondary">
                    ■ إيقاف
                </button>

            </div>

            <div id="status">
                جارٍ تجهيز الـ Avatar...
            </div>

            <div class="note">
                اكتب كلمات موجودة في قاموس SiGML.
            </div>

        </div>


        <div class="card avatar-panel">

            <h2>Avatar ثلاثي الأبعاد</h2>

            <div
                class="CWASAAvatar av0"
                id="avatar">
            </div>

            <div class="mini-controls">

                <button onclick="CWASA.stopSiGML(0)">
                    إيقاف الحركة
                </button>

            </div>

        </div>

    </section>


    <section class="card">

        <h2>حالة الترجمة</h2>

        <pre id="debug">
لم تبدأ الترجمة بعد.
        </pre>

    </section>

</div>


<script>
    const dictionaryUrl = "{{ url('/sign-language/dictionary') }}";
</script>

<script src="{{ asset('sign-language/app.js') }}"></script>

</body>
</html>