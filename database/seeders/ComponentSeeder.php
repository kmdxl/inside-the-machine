<?php

namespace Database\Seeders;

use App\Models\Component;
use Illuminate\Database\Seeder;

class ComponentSeeder extends Seeder
{
    public function run(): void
    {
        $components = [
            [
                'title' => 'Central Processing Unit (CPU)',
                'category' => 'Processor',
                'summary' => 'The main processor that executes instructions and coordinates computer operations. | المعالج الرئيسي الذي ينفذ التعليمات وينسق عمليات الحاسوب.',
                'content' => "ENGLISH\n\nThe Central Processing Unit (CPU) is responsible for executing program instructions and coordinating operations across the computer. It performs calculations, processes logical operations, and manages tasks requested by software.\n\nImportant characteristics include the number of cores and threads, clock frequency, cache memory, architecture, and compatibility with the motherboard socket. Clock frequency alone does not determine overall processor performance.\n\nالعربية\n\nوحدة المعالجة المركزية هي المسؤولة عن تنفيذ تعليمات البرامج وتنسيق العمليات داخل الحاسوب. تقوم بالعمليات الحسابية والمنطقية وتعالج المهام التي تطلبها البرامج.\n\nمن خصائصها المهمة عدد الأنوية والخيوط، والتردد، والذاكرة المخبأة، والمعمارية، والتوافق مع مقبس اللوحة الأم. ولا يكفي التردد وحده للحكم على أداء المعالج.",
                'image_path' => 'images/components/cpu.jpg',
                'specifications' => [
                    'Primary function' => 'Instruction execution and system coordination',
                    'Core count' => 'Number of physical processing cores',
                    'Threads' => 'Supported execution threads',
                    'Clock frequency' => 'Operating frequency, commonly measured in GHz',
                    'Cache' => 'L1, L2 and L3 cache levels',
                    'Compatibility' => 'Socket and motherboard chipset support',
                ],
            ],
            [
                'title' => 'Graphics Processing Unit (GPU)',
                'category' => 'Graphics',
                'summary' => 'A specialized processor designed to handle graphics and highly parallel computations. | معالج متخصص في معالجة الرسوميات والعمليات المتوازية.',
                'content' => "ENGLISH\n\nThe Graphics Processing Unit (GPU) handles graphics rendering and other workloads that benefit from parallel processing. It is essential for displaying complex visuals in games, creative applications, simulations, and other demanding workloads.\n\nA GPU can be integrated into the CPU or provided as a dedicated graphics card. Important characteristics include graphics memory (VRAM), memory bandwidth, processing architecture, power requirements, and supported display outputs.\n\nالعربية\n\nوحدة معالجة الرسوميات مسؤولة عن عرض الرسوم والصور ومعالجة المهام التي تستفيد من تنفيذ العمليات بالتوازي. وهي مهمة للألعاب والتصميم والمحاكاة والتطبيقات المرئية المتقدمة.\n\nقد تكون مدمجة داخل المعالج المركزي أو موجودة في بطاقة رسومية مستقلة. تشمل خصائصها ذاكرة الفيديو، وعرض نطاق الذاكرة، والمعمارية، ومتطلبات الطاقة، ومنافذ العرض المدعومة.",
                'image_path' => 'images/components/gpu.jpg',
                'specifications' => [
                    'Primary function' => 'Graphics rendering and parallel processing',
                    'Implementation' => 'Integrated or dedicated',
                    'Graphics memory' => 'VRAM capacity and memory type',
                    'Memory bandwidth' => 'Rate at which graphics memory transfers data',
                    'Power requirements' => 'Power consumption and connector requirements',
                    'Display outputs' => 'Supported monitor connection standards',
                ],
            ],
            [
                'title' => 'Random Access Memory (RAM)',
                'category' => 'Memory',
                'summary' => 'Temporary working memory that stores data currently needed by the processor. | ذاكرة مؤقتة تحتفظ بالبيانات التي يحتاج إليها المعالج أثناء العمل.',
                'content' => "ENGLISH\n\nRandom Access Memory (RAM) provides temporary storage for data and instructions that the CPU needs to access quickly. It helps applications run smoothly and allows the computer to handle multiple tasks.\n\nRAM is volatile, which means its stored data is lost when power is removed. Important characteristics include capacity, memory generation, speed, latency, channel configuration, and physical form factor. Memory compatibility depends on the motherboard and processor.\n\nالعربية\n\nذاكرة الوصول العشوائي هي مساحة تخزين مؤقتة للبيانات والتعليمات التي يحتاج المعالج إلى الوصول إليها بسرعة. تساعد على تشغيل التطبيقات والتعامل مع عدة مهام في الوقت نفسه.\n\nتُعد RAM ذاكرة متطايرة، أي أن بياناتها تُفقد عند انقطاع الطاقة. من خصائصها السعة، وجيل الذاكرة، والسرعة، وزمن الاستجابة، وعدد القنوات، والشكل الفيزيائي. ويعتمد توافقها على اللوحة الأم والمعالج.",
                'image_path' => 'images/components/ram.jpg',
                'specifications' => [
                    'Capacity' => 'Total installed memory, commonly measured in GB',
                    'Generation' => 'DDR memory generation',
                    'Data rate' => 'Supported memory transfer rate',
                    'Latency' => 'Memory access timing characteristics',
                    'Channels' => 'Single-channel, dual-channel or other supported configurations',
                    'Form factor' => 'DIMM or SO-DIMM',
                ],
            ],
            [
                'title' => 'Motherboard',
                'category' => 'Mainboard',
                'summary' => 'The main circuit board that connects the processor, memory, storage, and other components. | اللوحة الرئيسية التي تربط المعالج والذاكرة والتخزين وبقية المكونات.',
                'content' => "ENGLISH\n\nThe motherboard is the main circuit board of a computer. It provides the electrical connections and communication pathways that allow the CPU, RAM, storage devices, graphics cards, and peripherals to work together.\n\nIts compatibility is determined by characteristics such as CPU socket, chipset, memory support, expansion slots, form factor, and available connectors. The motherboard also influences upgrade options and the number of devices a system can support.\n\nالعربية\n\nاللوحة الأم هي لوحة الدوائر الرئيسية في الحاسوب. توفر التوصيلات الكهربائية ومسارات الاتصال التي تسمح للمعالج والذاكرة ووحدات التخزين وبطاقات التوسعة والأجهزة الطرفية بالعمل معًا.\n\nيتحدد توافقها من خلال خصائص مثل مقبس المعالج، والشريحة الإلكترونية، ودعم الذاكرة، ومنافذ التوسعة، والحجم الفيزيائي، والتوصيلات المتاحة. كما تؤثر في خيارات الترقية وعدد الأجهزة التي يمكن للنظام دعمها.",
                'image_path' => 'images/components/motherboard.jpg',
                'specifications' => [
                    'CPU socket' => 'Supported processor socket',
                    'Chipset' => 'Platform chipset and supported features',
                    'Form factor' => 'ATX, Micro-ATX, Mini-ITX or other formats',
                    'Memory support' => 'Supported memory generation and capacity',
                    'Expansion slots' => 'PCI Express slot configuration',
                    'Storage connections' => 'Supported M.2 and SATA connections',
                ],
            ],
            [
                'title' => 'Storage (SSD / HDD)',
                'category' => 'Storage',
                'summary' => 'Non-volatile devices that preserve operating systems, applications, and personal files. | وحدات تخزين تحتفظ بنظام التشغيل والبرامج والملفات حتى بعد إيقاف التشغيل.',
                'content' => "ENGLISH\n\nStorage devices provide non-volatile space for operating systems, applications, documents, and other files. Unlike RAM, stored information remains available after the computer is turned off.\n\nSolid State Drives (SSDs) use flash memory and have no moving mechanical parts. Hard Disk Drives (HDDs) store data magnetically on rotating disks. Important characteristics include capacity, interface, transfer performance, physical form factor, and durability.\n\nالعربية\n\nتوفر وحدات التخزين مساحة دائمة لحفظ نظام التشغيل والبرامج والمستندات والملفات الأخرى. وعلى خلاف ذاكرة RAM، تبقى البيانات محفوظة بعد إيقاف تشغيل الحاسوب.\n\nتستخدم وحدات SSD ذاكرة فلاش دون أجزاء ميكانيكية متحركة، بينما تخزن وحدات HDD البيانات مغناطيسيًا على أقراص دوارة. من خصائص التخزين السعة، وواجهة الاتصال، وسرعة نقل البيانات، والحجم الفيزيائي، والتحمل.",
                'image_path' => 'images/components/storage.jpg',
                'specifications' => [
                    'Technology' => 'Solid State Drive (SSD) or Hard Disk Drive (HDD)',
                    'Capacity' => 'Available storage space',
                    'Interface' => 'SATA, NVMe over PCIe or other supported interfaces',
                    'Form factor' => '2.5-inch, 3.5-inch or M.2',
                    'Performance' => 'Sequential and random read/write behavior',
                    'Durability' => 'Endurance and operating characteristics',
                ],
            ],
            [
                'title' => 'Power Supply Unit (PSU)',
                'category' => 'Power',
                'summary' => 'Converts incoming electrical power into regulated outputs used by computer components. | تحول الطاقة الكهربائية الداخلة إلى مخارج منظمة تستخدمها مكونات الحاسوب.',
                'content' => "ENGLISH\n\nThe Power Supply Unit (PSU) converts alternating current from the wall outlet into regulated direct current required by computer components. It distributes electrical power to the motherboard, processor, graphics card, storage devices, and cooling equipment.\n\nImportant characteristics include rated output power, efficiency, connector availability, electrical protections, and physical dimensions. A suitable power supply must meet the system's requirements and provide compatible connections.\n\nالعربية\n\nوحدة تزويد الطاقة تحول التيار المتردد القادم من مقبس الكهرباء إلى تيار مستمر منظم تحتاج إليه مكونات الحاسوب. وتوزع الطاقة على اللوحة الأم والمعالج والبطاقة الرسومية ووحدات التخزين والتبريد.\n\nمن خصائصها المهمة القدرة الكهربائية، والكفاءة، والتوصيلات المتاحة، ووسائل الحماية الكهربائية، والأبعاد الفيزيائية. يجب اختيار وحدة متوافقة مع متطلبات النظام وتوصيلاته.",
                'image_path' => 'images/components/psu.jpg',
                'specifications' => [
                    'Rated power' => 'Maximum specified output in watts',
                    'Efficiency' => 'Power conversion efficiency and certification',
                    'Connectors' => 'Motherboard, CPU, GPU and storage connectors',
                    'Modularity' => 'Non-modular, semi-modular or fully modular cables',
                    'Protection features' => 'Supported electrical protection mechanisms',
                    'Form factor' => 'ATX, SFX or other compatible formats',
                ],
            ],
            [
                'title' => 'Cooling System',
                'category' => 'Cooling',
                'summary' => 'Removes heat generated by computer components to help maintain stable operating conditions. | نظام يبدد الحرارة الناتجة عن المكونات للمساعدة في الحفاظ على استقرار التشغيل.',
                'content' => "ENGLISH\n\nA computer cooling system transfers heat away from components such as the CPU and GPU. Effective cooling helps maintain stable operation and reduces the likelihood of thermal performance limitations.\n\nCommon solutions include air cooling, which uses heatsinks and fans, and liquid cooling, which circulates coolant through a loop containing a pump, radiator, and fans. Important considerations include thermal performance, noise, compatibility, size, and airflow.\n\nالعربية\n\nيعمل نظام التبريد على نقل الحرارة بعيدًا عن مكونات مثل المعالج المركزي والمعالج الرسومي. ويساعد التبريد الفعال على استقرار التشغيل وتقليل احتمالية انخفاض الأداء بسبب ارتفاع الحرارة.\n\nتشمل الحلول الشائعة التبريد الهوائي الذي يستخدم المشتتات والمراوح، والتبريد السائل الذي يحرك سائل التبريد ضمن دائرة تحتوي على مضخة ومبرد ومراوح. من العوامل المهمة الأداء الحراري والضجيج والتوافق والحجم وتدفق الهواء.",
                'image_path' => 'images/components/cooling.jpg',
                'specifications' => [
                    'Cooling method' => 'Air cooling or liquid cooling',
                    'Compatibility' => 'Supported CPU sockets and component clearances',
                    'Thermal performance' => 'Heat dissipation capability',
                    'Noise' => 'Acoustic output during operation',
                    'Dimensions' => 'Heatsink, fan or radiator dimensions',
                    'Airflow' => 'Fan size, speed and airflow characteristics',
                ],
            ],
            [
                'title' => 'PC Case',
                'category' => 'Chassis',
                'summary' => 'The enclosure that houses and protects computer components while supporting airflow and expansion. | الهيكل الذي يضم مكونات الحاسوب ويحميها ويدعم تدفق الهواء والتوسعة.',
                'content' => "ENGLISH\n\nThe PC case houses the internal components and provides physical protection, mounting points, cable management space, and airflow paths. It also determines how the system looks and how easily components can be installed or upgraded.\n\nImportant characteristics include supported motherboard form factors, graphics card clearance, CPU cooler height clearance, radiator support, drive mounting options, front-panel connections, and overall dimensions.\n\nالعربية\n\nهيكل الحاسوب يضم المكونات الداخلية ويوفر لها الحماية ومواقع التثبيت ومساحة لتنظيم الكابلات ومسارات لتدفق الهواء. كما يؤثر في المظهر العام وسهولة تركيب المكونات وترقيتها.\n\nمن خصائصه المهمة أحجام اللوحات الأم المدعومة، والمساحة المتاحة للبطاقة الرسومية ومبرد المعالج، ودعم المبردات، ومواقع تركيب وحدات التخزين، ومنافذ الواجهة الأمامية، والأبعاد الكلية.",
                'image_path' => 'images/components/case.jpg',
                'specifications' => [
                    'Motherboard support' => 'Supported motherboard form factors',
                    'GPU clearance' => 'Maximum supported graphics card length',
                    'CPU cooler clearance' => 'Maximum supported cooler height',
                    'Radiator support' => 'Supported radiator sizes and mounting positions',
                    'Drive bays' => 'Available 2.5-inch and 3.5-inch mounting positions',
                    'Front I/O' => 'Available USB, audio and other front-panel connections',
                ],
            ],
        ];

        foreach ($components as $component) {
            Component::updateOrCreate(
                ['title' => $component['title']],
                $component
            );
        }
    }
}
