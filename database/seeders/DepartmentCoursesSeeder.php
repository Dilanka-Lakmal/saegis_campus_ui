<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DepartmentCoursesSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        // =========================================================
        // 1. ALL 4 FACULTIES
        // =========================================================
        $faculties = [
            [
                'slug' => 'faculty-of-management',
                'name' => 'Faculty of Management, Humanities & Social Sciences',
                'tag' => 'Faculty',
                'icon' => 'fa-building-columns',
                'image' => 'images/department/management.jpg',
                'description' => "Empowering tomorrow's leaders - Learn to lead, inspire, and achieve with us!",
                'link' => '/faculty-of-management',
                'order' => 1,
            ],
            [
                'slug' => 'faculty-of-computing',
                'name' => 'Faculty of Computing & Technology',
                'tag' => 'Faculty',
                'icon' => 'fa-laptop-code',
                'image' => 'images/department/computing.jpg',
                'description' => 'Experience the future of innovation - Where technology meets creativity, and possibilities are endless!',
                'link' => '/faculty-of-computing',
                'order' => 2,
            ],
            [
                'slug' => 'postgraduate-courses',
                'name' => 'Faculty of Postgraduate Studies',
                'tag' => 'Postgraduate',
                'icon' => 'fa-graduation-cap',
                'image' => 'images/department/postgraduate.jpg',
                'description' => 'Advance your executive leadership and research expertise with globally recognized postgraduate qualifications.',
                'link' => '/postgraduate-courses',
                'order' => 3,
            ],
            [
                'slug' => 'international-studies',
                'name' => 'International Programs',
                'tag' => 'International',
                'icon' => 'fa-globe',
                'image' => 'images/department/international.jpg',
                'description' => 'Explore international study opportunities with our partner institutions including Pearson and Canterbury Christ Church University.',
                'link' => '/international-studies',
                'order' => 4,
            ],
        ];

        $facultyIds = [];
        foreach ($faculties as $fac) {
            DB::table('faculties')->updateOrInsert(
                ['slug' => $fac['slug']],
                array_merge($fac, ['updated_at' => $now, 'created_at' => $now])
            );
            $facultyIds[$fac['slug']] = DB::table('faculties')->where('slug', $fac['slug'])->value('id');
        }

        // =========================================================
        // 2. ALL 3 DEPARTMENTS
        // =========================================================
        $departments = [
            [
                'slug' => 'department-of-management',
                'faculty_slug' => 'faculty-of-management',
                'name' => 'Department of Management',
                'card_number' => '01',
                'description' => "The Department of Management at Saegis Campus is dedicated to developing future-ready corporate leaders, entrepreneurs, and management professionals. Through industry-focused curricula, world-class academic partnerships, and practical learning frameworks, our students gain the strategic vision and practical acumen required to excel in today's dynamic global marketplace.",
                'hero_image' => '/images/inner_pages_banner/news_and_events.jpg',
            ],
            [
                'slug' => 'department-of-languages',
                'faculty_slug' => 'faculty-of-management',
                'name' => 'Department of Languages',
                'card_number' => '02',
                'description' => 'The Department of Languages at Saegis Campus is dedicated to empowering students through comprehensive linguistic, literature, and communication training. Our programs foster advanced communication skills, analytical thinking, and global cultural awareness, preparing graduates for key roles in international relations, education, corporate communications, and digital media.',
                'hero_image' => '/images/inner_pages_banner/news_and_events.jpg',
            ],
            [
                'slug' => 'department-of-computing',
                'faculty_slug' => 'faculty-of-computing',
                'name' => 'Department of Computing & Technologies',
                'card_number' => '01',
                'description' => 'The Department of Computing & Technologies at Saegis Campus is dedicated to developing world-class IT software engineers, cybersecurity specialists, data scientists, and network architects. Through hands-on laboratory experiences, industry-aligned curricula, and academic partnerships with global powerhouses like Canterbury Christ Church University and Pearson BTEC, we empower students to lead innovation in the evolving global digital economy.',
                'hero_image' => '/images/computer-department.jpg',
            ],
        ];

        $deptIds = [];
        foreach ($departments as $dept) {
            $facId = $facultyIds[$dept['faculty_slug']];
            unset($dept['faculty_slug']);

            DB::table('departments')->updateOrInsert(
                ['slug' => $dept['slug']],
                array_merge($dept, [
                    'faculty_id' => $facId,
                    'updated_at' => $now,
                    'created_at' => $now,
                ])
            );
            $deptIds[$dept['slug']] = DB::table('departments')->where('slug', $dept['slug'])->value('id');
        }

        // =========================================================
        // 3. ALL COURSE CATEGORIES
        // =========================================================
        $categories = [
            [
                'slug' => 'undergraduate',
                'name' => 'Undergraduate Degrees',
                'icon' => 'fa-graduation-cap',
                'description' => 'Four-year UGC-recognized honours degree programmes designed for future leaders.',
                'order' => 1,
            ],
            [
                'slug' => 'top-up',
                'name' => 'Top-Up Degrees',
                'icon' => 'fa-globe-americas',
                'description' => 'Offered in exclusive partnership with Canterbury Christ Church University (UK).',
                'order' => 2,
            ],
            [
                'slug' => 'hnd',
                'name' => 'Higher National Diplomas (HND)',
                'icon' => 'fa-layer-group',
                'description' => 'Pearson UK qualifications providing direct access to UK top-up degrees.',
                'order' => 3,
            ],
            [
                'slug' => 'diplomas',
                'name' => 'Diplomas & Professional Certifications',
                'icon' => 'fa-award',
                'description' => 'Specialized certifications tailored for immediate corporate deployment.',
                'order' => 4,
            ],
            [
                'slug' => 'certifications',
                'name' => 'Certifications & Dual Programmes',
                'icon' => 'fa-certificate',
                'description' => 'Multi-disciplinary certification programmes blending language proficiency with technical skills.',
                'order' => 5,
            ],
            [
                'slug' => 'foundation',
                'name' => 'Foundation Programmes',
                'icon' => 'fa-shield-alt',
                'description' => 'International Level 3 foundation entry pathways into undergraduate degrees.',
                'order' => 6,
            ],
        ];

        $catIds = [];
        foreach ($categories as $cat) {
            DB::table('course_categories')->updateOrInsert(
                ['slug' => $cat['slug']],
                array_merge($cat, ['updated_at' => $now, 'created_at' => $now])
            );
            $catIds[$cat['slug']] = DB::table('course_categories')->where('slug', $cat['slug'])->value('id');
        }

        // =========================================================
        // 4. ALL COURSES ACROSS ALL 3 DEPARTMENTS (26 COURSES)
        // =========================================================
        $courses = [
            // ---------------------------------------------------------
            // A. DEPARTMENT OF MANAGEMENT (12 Courses)
            // ---------------------------------------------------------
            [
                'department' => 'department-of-management',
                'category' => 'undergraduate',
                'slug' => 'bbm-honours',
                'title' => 'Bachelor of Business Management Honours',
                'image' => '/images/programs/management/bachelor-of-business-management-honours-1756411095.jpg',
                'short_description' => 'The Bachelor of Business Management (Honours) Degree is a four-year academic program comprising 120 credits, designed to provide students with a solid foundation in core management principles and practice.',
                'duration' => '48 Months',
                'credits' => 120,
                'order' => 1,
            ],
            [
                'department' => 'department-of-management',
                'category' => 'undergraduate',
                'slug' => 'bbm-hrm',
                'title' => 'Bachelor of Business Management Honours in HRM',
                'image' => '/images/programs/management/bachelor-of-business-management-honours-in-hrm-1756411293.jpg',
                'short_description' => 'The Bachelor of Business Management Honours in Human Resource Management is a four-year degree program totaling 120 academic credits, designed to develop future professionals with specialized strategic HR knowledge.',
                'duration' => '48 Months',
                'credits' => 120,
                'order' => 2,
            ],
            [
                'department' => 'department-of-management',
                'category' => 'undergraduate',
                'slug' => 'bbm-marketing',
                'title' => 'Bachelor of Business Management Honours in Marketing',
                'image' => '/images/programs/management/bachelor-of-business-management-honours-in-marketing-1756411431.jpg',
                'short_description' => 'The Bachelor of Business Management Honours in Marketing is a four-year degree program comprising 120 academic credits, designed to provide students with a strong foundation in modern marketing principles.',
                'duration' => '48 Months',
                'credits' => 120,
                'order' => 3,
            ],
            [
                'department' => 'department-of-management',
                'category' => 'undergraduate',
                'slug' => 'bbm-accounting-finance',
                'title' => 'Bachelor of Business Management Honours in Accounting & Finance',
                'image' => '/images/programs/management/bachelor-of-business-management-honours-in-accounting-&-finance-1756411609.jpg',
                'short_description' => 'The Bachelor of Business Management Honours in Accounting & Finance is a four-year degree program comprising 120 academic credits, designed to develop theoretical and practical financial expertise.',
                'duration' => '48 Months',
                'credits' => 120,
                'order' => 4,
            ],
            [
                'department' => 'department-of-management',
                'category' => 'undergraduate',
                'slug' => 'bbm-logistics-scm',
                'title' => 'Bachelor of Business Management Honours in Logistics and Supply Chain Management',
                'image' => '/images/programs/management/bachelor-of-business-management-honours-in-logistics-and-supply-chain-management-1756411819.jpg',
                'short_description' => 'The Bachelor of Business Management (Honours) in Logistics and Supply Chain Management Degree is a four-year academic program comprising 120 credits, designed to provide students with a solid foundation in logistics, supply chain management, and industry practices.',
                'duration' => '48 Months',
                'credits' => 120,
                'order' => 5,
            ],
            [
                'department' => 'department-of-management',
                'category' => 'undergraduate',
                'slug' => 'bba',
                'title' => 'Bachelor of Business Administration',
                'image' => '/images/programs/management/bachelor-of--business-administration-1756411975.jpg',
                'short_description' => 'The Bachelor of Business Administration is a three-year degree program designed to provide students with a solid foundation in core areas of business and management.',
                'duration' => '36 Months',
                'credits' => 90,
                'order' => 6,
            ],
            [
                'department' => 'department-of-management',
                'category' => 'undergraduate',
                'slug' => 'bbm-tourism-hospitality',
                'title' => 'Bachelor of Business Management Honours in Tourism and Hospitality Management',
                'image' => '/images/programs/management/bachelor-of-business-management-honours-in-tourism-and-hospitality-management-1756412136.jpg',
                'short_description' => 'The Bachelor of Business Management (Honours) in Tourism and Hospitality Management Degree is a four-year academic program designed to provide students with a solid foundation in tourism, hospitality management, and industry practices.',
                'duration' => '48 Months',
                'credits' => 120,
                'order' => 7,
            ],
            [
                'department' => 'department-of-management',
                'category' => 'top-up',
                'slug' => 'bsc-business-management',
                'title' => 'BSc (Hons) Business Management (Top-Up)',
                'image' => '/images/programs/management/BSc (Hons) Business Management_1756410038.jpg',
                'short_description' => 'The BSc (Hons) in Business Management, offered in exclusive partnership with Canterbury Christ Church University, is meticulously designed to provide you with comprehensive skills for corporate leadership.',
                'duration' => '12 Months',
                'credits' => 120,
                'order' => 1,
            ],
            [
                'department' => 'department-of-management',
                'category' => 'top-up',
                'slug' => 'bsc-accounting-finance',
                'title' => 'BSc (Hons) Accounting & Finance (Top-Up)',
                'image' => '/images/programs/management/bsc-(hons)-accounting-&-finance-1756414414.jpg',
                'short_description' => 'The BSc (Hons) in Accounting & Finance, offered with Canterbury Christ Church University, is structured to equip students with in-depth analytical and financial knowledge.',
                'duration' => '12 Months',
                'credits' => 120,
                'order' => 2,
            ],
            [
                'department' => 'department-of-management',
                'category' => 'hnd',
                'slug' => 'hnd-business-management',
                'title' => 'HND in Business (Business Management)',
                'image' => '/images/programs/management/hnd-in-business-(business-management)-1756414349.jpg',
                'short_description' => 'BTEC Higher Nationals are internationally-recognised qualifications equivalent to the first two years of a university degree.',
                'duration' => '24 Months',
                'credits' => 240,
                'order' => 1,
            ],
            [
                'department' => 'department-of-management',
                'category' => 'hnd',
                'slug' => 'hnd-accounting-finance',
                'title' => 'HND in Business (Accounting & Finance)',
                'image' => '/images/programs/management/hnd-in-business-(accounting-and-finance)-1756412765.jpg',
                'short_description' => 'BTEC Higher Nationals at Level 4 and 5 offer practical vocational preparation for accounting and financial management roles.',
                'duration' => '24 Months',
                'credits' => 240,
                'order' => 2,
            ],
            [
                'department' => 'department-of-management',
                'category' => 'diplomas',
                'slug' => 'diploma-event-management-marketing',
                'title' => 'Diploma in Event Management & Marketing',
                'image' => '/images/programs/management/pearson-international-level3-event-management.jpg',
                'short_description' => 'Pearson BTEC International Level 3 Specialist Diploma designed for students seeking specialist practical training in international event management.',
                'external_url' => 'https://iemms.saegis.ac.lk/',
                'duration' => '12 Months',
                'credits' => 60,
                'order' => 1,
            ],

            // ---------------------------------------------------------
            // B. DEPARTMENT OF COMPUTING & TECHNOLOGIES (11 Courses)
            // ---------------------------------------------------------
            [
                'department' => 'department-of-computing',
                'category' => 'undergraduate',
                'slug' => 'bsc-computer-science',
                'title' => 'BSc (Hons) Computer Science',
                'image' => '/images/programs/management/bsc-(hons)-computer-science-1756412989.jpg',
                'short_description' => 'The BSc (Hons) in Computer Science intends to provide comprehensive theoretical foundations and practical skills across algorithmic problem solving, software design, and modern computing systems.',
                'duration' => '48 Months',
                'credits' => 120,
                'order' => 1,
            ],
            [
                'department' => 'department-of-computing',
                'category' => 'undergraduate',
                'slug' => 'bsc-software-engineering',
                'title' => 'BSc (Hons) Software Engineering',
                'image' => '/images/programs/management/bsc-(hons)-software-engineering-1756413041.jpg',
                'short_description' => 'The BSc (Hons) in Software Engineering prepares students to engineer complex enterprise applications through rigorous software architecture, agile methodologies, and modern programming practices.',
                'duration' => '48 Months',
                'credits' => 120,
                'order' => 2,
            ],
            [
                'department' => 'department-of-computing',
                'category' => 'undergraduate',
                'slug' => 'bsc-information-technology',
                'title' => 'BSc (Hons) Information Technology',
                'image' => '/images/programs/management/bsc-(hons)-information-technology-1756413080.jpg',
                'short_description' => 'The BSc (Hons) in Information Technology degree delivers specialized knowledge in database management, web systems development, network security, and IT infrastructure management.',
                'duration' => '48 Months',
                'credits' => 120,
                'order' => 3,
            ],
            [
                'department' => 'department-of-computing',
                'category' => 'undergraduate',
                'slug' => 'bit',
                'title' => 'Bachelor of Information Technology (BIT)',
                'image' => '/images/programs/management/bachelor-of-information-technology-1756413138.jpg',
                'short_description' => 'The Bachelor of Information Technology (BIT) is a three-year degree program providing students with strong practical competence across modern software development and cloud technologies.',
                'duration' => '36 Months',
                'credits' => 90,
                'order' => 4,
            ],
            [
                'department' => 'department-of-computing',
                'category' => 'hnd',
                'slug' => 'hnd-network-engineering',
                'title' => 'BTEC HND in Computing (Network Engineering)',
                'image' => '/images/programs/management/higher-national-diploma-in-network-engineering-1756413174.jpg',
                'short_description' => 'Pearson BTEC Level 5 HND in Network Engineering offers extensive practical training in network architecture, routing, protocols, and infrastructure security.',
                'duration' => '24 Months',
                'credits' => 240,
                'order' => 1,
            ],
            [
                'department' => 'department-of-computing',
                'category' => 'hnd',
                'slug' => 'btec-ai',
                'title' => 'BTEC Artificial Intelligence (AI) Solutions & Applications',
                'image' => '/images/programs/btec-artificial-intelligence-(ai)-solutions-and-applications-1788501539.jpg',
                'short_description' => 'Designed to equip learners with cutting-edge expertise in machine learning, neural networks, natural language processing, and AI application engineering.',
                'duration' => '24 Months',
                'credits' => 240,
                'order' => 2,
            ],
            [
                'department' => 'department-of-computing',
                'category' => 'hnd',
                'slug' => 'btec-cybersecurity',
                'title' => 'BTEC Cybersecurity',
                'image' => '/images/programs/btec-cybersecurity-1788501832.jpg',
                'short_description' => 'A specialized digital security qualification covering vulnerability assessments, ethical hacking, digital forensics, and defensive network security.',
                'duration' => '24 Months',
                'credits' => 240,
                'order' => 3,
            ],
            [
                'department' => 'department-of-computing',
                'category' => 'top-up',
                'slug' => 'beng-software-engineering',
                'title' => 'BEng (Hons) Software Engineering (Top-Up)',
                'image' => '/images/programs/management/beng-(hons)-software-engineering-1756413829.jpg',
                'short_description' => 'Offered with Canterbury Christ Church University, this engineering top-up focuses on software engineering patterns, system reliability, and full-stack development.',
                'duration' => '12 Months',
                'credits' => 120,
                'order' => 1,
            ],
            [
                'department' => 'department-of-computing',
                'category' => 'top-up',
                'slug' => 'bsc-data-computing-intelligence',
                'title' => 'BSc (Hons) Data Computing Intelligence',
                'image' => '/images/programs/bsc-(hons)-data-computing-intelligence-1787542113.png',
                'short_description' => 'A specialized top-up programme equipping students with data engineering, big data analytics, visualization, and intelligent decision-support skills.',
                'duration' => '12 Months',
                'credits' => 120,
                'order' => 2,
            ],
            [
                'department' => 'department-of-computing',
                'category' => 'top-up',
                'slug' => 'bsc-computer-forensics-cybersecurity',
                'title' => 'BSc (Hons) Computer Forensics & Cybersecurity',
                'image' => '/images/programs/bsc-(hons)-computer-forensics-and-security-1787543630.jpg',
                'short_description' => 'Delivers specialized training in evidence collection, digital investigation, network forensics, and cybersecurity operations management.',
                'duration' => '12 Months',
                'credits' => 120,
                'order' => 3,
            ],
            [
                'department' => 'department-of-computing',
                'category' => 'foundation',
                'slug' => 'foundation-diploma-it',
                'title' => 'Pearson BTEC International Level 3 Foundation Diploma in IT',
                'image' => '/images/programs/management/pearson-btec-international-level-3-foundation-diploma-in-information-technology-1756413494.jpg',
                'short_description' => 'A 135-credit foundation diploma (540 GLH) providing learners with fundamental computing skills required for direct admission to undergraduate IT degrees.',
                'duration' => '12 Months',
                'credits' => 135,
                'order' => 1,
            ],

            // ---------------------------------------------------------
            // C. DEPARTMENT OF LANGUAGES (3 Courses)
            // ---------------------------------------------------------
            [
                'department' => 'department-of-languages',
                'category' => 'undergraduate',
                'slug' => 'ba-english',
                'title' => 'Bachelor of Arts in English',
                'image' => '/images/programs/management/Bachelor-of-Arts-in-English.jpg',
                'short_description' => 'The BA in English is a well-structured degree designed to develop advanced skills in language, literature, and communication. Students gain strong abilities in critical thinking, academic writing, and literary analysis.',
                'duration' => '36 Months',
                'credits' => 90,
                'order' => 1,
            ],
            [
                'department' => 'department-of-languages',
                'category' => 'certifications',
                'slug' => 'dual-certificate-english-it',
                'title' => 'Dual Certificate in English and Information Technology',
                'image' => '/images/programs/management/Bachelor-of-Arts-in-English.jpg',
                'short_description' => "The Dual Certificate in English and IT offers a unique blend of skills crucial in today's digital world. It equips students with strong communication abilities alongside foundational computing and IT competencies.",
                'duration' => '6 Months',
                'credits' => 30,
                'order' => 1,
            ],
            [
                'department' => 'department-of-languages',
                'category' => 'diplomas',
                'slug' => 'diploma-english',
                'title' => 'Diploma in English',
                'image' => '/images/programs/management/Bachelor-of-Arts-in-English.jpg',
                'short_description' => "The Pearson Assured Diploma in English is a prestigious and globally recognized qualification designed to validate candidates' English language proficiency across reading, writing, listening, and speaking.",
                'duration' => '12 Months',
                'credits' => 60,
                'order' => 1,
            ],
        ];

        foreach ($courses as $c) {
            $deptId = $deptIds[$c['department']];
            $catId  = $catIds[$c['category']];

            DB::table('courses')->updateOrInsert(
                ['slug' => $c['slug']],
                [
                    'department_id' => $deptId,
                    'category_id' => $catId,
                    'title' => $c['title'],
                    'image' => $c['image'],
                    'short_description' => $c['short_description'],
                    'external_url' => $c['external_url'] ?? null,
                    'duration' => $c['duration'],
                    'credits' => $c['credits'],
                    'is_active' => true,
                    'order' => $c['order'],
                    'updated_at' => $now,
                    'created_at' => $now,
                ]
            );
        }
    }
}
