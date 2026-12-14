<?php

return [
    'entries' => [
        'Central Processing Unit (CPU)' => [
            'title' => 'وحدة المعالجة المركزية (CPU)',
            'category' => 'المعالجة',
            'specifications' => [
                'Primary function' => ['label' => 'الوظيفة الأساسية', 'value' => 'تنفيذ التعليمات وتنسيق عمليات النظام'],
                'Core count' => ['label' => 'عدد الأنوية', 'value' => 'عدد أنوية المعالجة الفعلية'],
                'Threads' => ['label' => 'خيوط المعالجة', 'value' => 'عدد خيوط التنفيذ التي يدعمها المعالج'],
                'Clock frequency' => ['label' => 'تردد الساعة', 'value' => 'تردد التشغيل، ويُقاس عادةً بالغيغاهرتز (GHz)'],
                'Cache' => ['label' => 'الذاكرة المخبأة', 'value' => 'مستويات الذاكرة المخبأة L1 وL2 وL3'],
                'Compatibility' => ['label' => 'التوافق', 'value' => 'توافق مقبس المعالج مع اللوحة الأم وشريحتها'],
            ],
        ],
        'Graphics Processing Unit (GPU)' => [
            'title' => 'وحدة معالجة الرسوميات (GPU)',
            'category' => 'الرسوميات',
            'specifications' => [
                'Primary function' => ['label' => 'الوظيفة الأساسية', 'value' => 'عرض الرسوميات ومعالجة البيانات بالتوازي'],
                'Implementation' => ['label' => 'طريقة التثبيت', 'value' => 'مدمجة أو بطاقة رسومية مستقلة'],
                'Graphics memory' => ['label' => 'ذاكرة الرسوميات', 'value' => 'سعة ذاكرة الفيديو (VRAM) ونوعها'],
                'Memory bandwidth' => ['label' => 'عرض نطاق الذاكرة', 'value' => 'معدل نقل البيانات من ذاكرة الرسوميات وإليها'],
                'Power requirements' => ['label' => 'متطلبات الطاقة', 'value' => 'استهلاك الطاقة ومتطلبات موصلات التغذية'],
                'Display outputs' => ['label' => 'مخارج العرض', 'value' => 'معايير توصيل الشاشات المدعومة'],
            ],
        ],
        'Random Access Memory (RAM)' => [
            'title' => 'ذاكرة الوصول العشوائي (RAM)',
            'category' => 'الذاكرة',
            'specifications' => [
                'Capacity' => ['label' => 'السعة', 'value' => 'إجمالي الذاكرة المثبتة، ويُقاس عادةً بالغيغابايت (GB)'],
                'Generation' => ['label' => 'الجيل', 'value' => 'جيل ذاكرة DDR المدعوم'],
                'Data rate' => ['label' => 'معدل نقل البيانات', 'value' => 'معدل نقل البيانات الذي تدعمه الذاكرة'],
                'Latency' => ['label' => 'زمن الاستجابة', 'value' => 'خصائص توقيت الوصول إلى الذاكرة'],
                'Channels' => ['label' => 'القنوات', 'value' => 'تكوين قناة واحدة أو قناتين أو تكوينات أخرى مدعومة'],
                'Form factor' => ['label' => 'الشكل الفيزيائي', 'value' => 'وحدات DIMM أو SO-DIMM'],
            ],
        ],
        'Motherboard' => [
            'title' => 'اللوحة الأم',
            'category' => 'اللوحة الرئيسية',
            'specifications' => [
                'CPU socket' => ['label' => 'مقبس المعالج', 'value' => 'مقبس المعالج المدعوم'],
                'Chipset' => ['label' => 'الشريحة الإلكترونية', 'value' => 'شريحة المنصة والميزات التي تدعمها'],
                'Form factor' => ['label' => 'الحجم الفيزيائي', 'value' => 'الأحجام ATX وMicro-ATX وMini-ITX وغيرها'],
                'Memory support' => ['label' => 'دعم الذاكرة', 'value' => 'جيل الذاكرة والسعة المدعومان'],
                'Expansion slots' => ['label' => 'منافذ التوسعة', 'value' => 'تكوين منافذ PCI Express'],
                'Storage connections' => ['label' => 'وصلات التخزين', 'value' => 'وصلات M.2 وSATA المدعومة'],
            ],
        ],
        'Storage (SSD / HDD)' => [
            'title' => 'وحدات التخزين (SSD / HDD)',
            'category' => 'التخزين',
            'specifications' => [
                'Technology' => ['label' => 'التقنية', 'value' => 'وحدة تخزين SSD أو قرص HDD'],
                'Capacity' => ['label' => 'السعة', 'value' => 'مساحة التخزين المتاحة'],
                'Interface' => ['label' => 'واجهة الاتصال', 'value' => 'SATA أو NVMe عبر PCIe أو واجهات أخرى مدعومة'],
                'Form factor' => ['label' => 'الحجم الفيزيائي', 'value' => 'مقاس 2.5 بوصة أو 3.5 بوصة أو M.2'],
                'Performance' => ['label' => 'الأداء', 'value' => 'سلوك القراءة والكتابة التسلسلية والعشوائية'],
                'Durability' => ['label' => 'التحمل', 'value' => 'العمر التشغيلي وخصائص التحمل'],
            ],
        ],
        'Power Supply Unit (PSU)' => [
            'title' => 'وحدة تزويد الطاقة (PSU)',
            'category' => 'الطاقة',
            'specifications' => [
                'Rated power' => ['label' => 'القدرة الاسمية', 'value' => 'أقصى قدرة خرج محددة بالواط'],
                'Efficiency' => ['label' => 'الكفاءة', 'value' => 'كفاءة تحويل الطاقة وشهادات الاعتماد'],
                'Connectors' => ['label' => 'الموصلات', 'value' => 'موصلات اللوحة الأم والمعالج والبطاقة الرسومية والتخزين'],
                'Modularity' => ['label' => 'قابلية فصل الكابلات', 'value' => 'كابلات ثابتة أو شبه قابلة للفصل أو قابلة للفصل بالكامل'],
                'Protection features' => ['label' => 'خصائص الحماية', 'value' => 'آليات الحماية الكهربائية المدعومة'],
                'Form factor' => ['label' => 'الحجم الفيزيائي', 'value' => 'الأحجام ATX وSFX وغيرها من الأحجام المتوافقة'],
            ],
        ],
        'Cooling System' => [
            'title' => 'نظام التبريد',
            'category' => 'التبريد',
            'specifications' => [
                'Cooling method' => ['label' => 'طريقة التبريد', 'value' => 'تبريد هوائي أو تبريد سائل'],
                'Compatibility' => ['label' => 'التوافق', 'value' => 'مقابس المعالج والمساحات المتاحة للمكونات'],
                'Thermal performance' => ['label' => 'الأداء الحراري', 'value' => 'القدرة على تبديد الحرارة'],
                'Noise' => ['label' => 'مستوى الضجيج', 'value' => 'مستوى الصوت أثناء التشغيل'],
                'Dimensions' => ['label' => 'الأبعاد', 'value' => 'أبعاد المشتت أو المروحة أو المشعاع'],
                'Airflow' => ['label' => 'تدفق الهواء', 'value' => 'حجم المروحة وسرعتها وخصائص تدفق الهواء'],
            ],
        ],
        'PC Case' => [
            'title' => 'هيكل الحاسوب',
            'category' => 'الهيكل',
            'specifications' => [
                'Motherboard support' => ['label' => 'دعم اللوحة الأم', 'value' => 'أحجام اللوحات الأم المتوافقة'],
                'GPU clearance' => ['label' => 'المساحة المتاحة للبطاقة الرسومية', 'value' => 'أقصى طول مدعوم للبطاقة الرسومية'],
                'CPU cooler clearance' => ['label' => 'مساحة مبرد المعالج', 'value' => 'أقصى ارتفاع مدعوم لمبرد المعالج'],
                'Radiator support' => ['label' => 'دعم المشعات', 'value' => 'أحجام المشعات ومواضع تثبيتها المدعومة'],
                'Drive bays' => ['label' => 'أماكن وحدات التخزين', 'value' => 'مواضع تثبيت وحدات 2.5 بوصة و3.5 بوصة المتاحة'],
                'Front I/O' => ['label' => 'منافذ الواجهة الأمامية', 'value' => 'منافذ USB والصوت وغيرها من التوصيلات الأمامية'],
            ],
        ],
    ],
];
