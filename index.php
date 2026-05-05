<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charser="<php bloginfo('carset'); ?>">
    <meta name="viewport" content="width=device-widthh, initial-scale=1.0">
    <title>بوابة الخدمات الجماعية</title>
    <link rel="styleshheet" href="<?php echo get_stylesheet_uri(); ?>">
</head>
<body>
    <div class="lang-bar">
        <button onclick="changelang('ar')">العربية</button>
        <button" onclick="changelang('dr')">الدارجة</button>
        <button" onclick="changelang('dr')">Français</button>
    </div>
    <header>
        <h1 id="main-title">بوابة الخدمات الادارية للمواطنبن</h1>
        <p id="sub-title">خدمة الاطلاع على الوثائق المطلوبة</p>
    </header>
    <main class="services-grid">
        <div class="card" onclick="toggleDocs('death')">
            <h3 id="h-deathh">شهادة الوفاة</h3>   
            <div id="death" class="docs">
                <ul id="list-death">
                    <li>دفتر العائلة</li>
                    <li></li>
                </ul>
            </div>
        </div>
        <div class="card" onclick="toggleDocs('birth')">
            <h3 id="h-birth">شهادة الولادة</h3>
            <div id="birth" class="docs">
                <ul id="list-birth">
                    <li>بطاقة التعريف</li>
                    <li>البطاقة الوطنية</li>
                </ul>
            </div>
        </div>
        <div class="card" onclick="toggleDocs('legal')">
            <h3 id="h-legal">تصحيح الامضاء</h3>
            <div id="lagal" class="docs">
                <ul id="list-legal">
                    <li>البطاقة الوطنية</li>
                    <li>الوثيقة المراد توقيعها</li>
                </ul>
            </div>
        </div>
    </main>

    <script>
        const data ={
            ar: {
                title: "بوابة الخدمات الادارية للمواطنين", sub: "اختر الخدمة للاطلاع على الوثائق المطلوبة", 
                death: "شهادة الوفاة", birth: "شهادة الولادة", legal: "تصحيح الامضاء", famly: "شهادة التحمل العائلي",
                dDocs: "<li>دفتر العائلة</li>",
                iDocs: "<li>البطاقة الوطنية</li><li>الوثيقة المراد توقيعها</li>",
                fDocs: "<li>عقد الزواج</li><li>شهادة السكنى</li>",
            },
            dr: {
                title: "بوابة الخدمات عزل الخدمة",
                sub: "الوثائق",
                death: "شهادة الوفاة",
                legal: "تصحيح سينياتير",
                birth: "شهادة الازدياد",
                family: "شهادة التحمل العائلي",
                dDocs: "<li>الحالة المدنية</li>",
                bDocs: "<li>الحالة المدنية</li>",
                iDocs: "<li>لاكارط ناسيونال الاصلية</li><li>الورقة مراد توقيعها</li>",
                fDocs: "<li>عقد الزواج</li><li>شهادت السكنى</li>",
            },
            fr: {
                title: "portail des services communaux", sub: "Sélectionnez un service pour voir les documents",
                death: "Acte de décès",
                birth: "Acte de naissance",
                legal: "légalisation de signature", 
                family: "prise en charge famiiale",
                dDocs: "<li>Livret de famille</li>",
                bDocs: "<li>Extrait d'acte de naissance</li>",
                iDocs: "<li>CIN originale</li><li>le documment à signer</li>",
                fDocs: "<li>Acte de mariage</li><li>Certificat de résidence</li>"
                
            }
        };
        function toggleDocs(id){
            const el= document.get ElementById;
            el.style.display =(el.style.display === 'block')? 'none' : 'block';
        }
    </script>
</body>
</html>
    