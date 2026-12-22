<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Entry;
use App\Models\EntryRelation;
use App\Models\Timeline;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class SinboundLoreSeeder extends Seeder
{
    public function run(): void
    {
        // Admin lokal (ganti password sebelum deploy)
        $admin = User::updateOrCreate(
            ['email' => 'admin@sinbound.local'],
            [
                'name' => 'Sinbound Archivist',
                'password' => Hash::make('password123'),
                'is_admin' => true,
            ]
        );

        // 1. Kategori
        $categories = [
            'characters' => Category::updateOrCreate(
                ['slug' => 'characters'],
                ['name' => 'Characters', 'description' => 'Profil karakter utama, kontraktor, dan tokoh sejarah SINBOUND.', 'sort_order' => 1]
            ),
            'demons-contracts' => Category::updateOrCreate(
                ['slug' => 'demons-contracts'],
                ['name' => 'Demons & Contracts', 'description' => 'Entitas Demon, Sin Resonance, dan sistem kontrak.', 'sort_order' => 2]
            ),
            'factions-concepts' => Category::updateOrCreate(
                ['slug' => 'factions-concepts'],
                ['name' => 'Factions & Concepts', 'description' => 'Organisasi, kelompok konseptual, dan doktrin dunia.', 'sort_order' => 3]
            ),
            'locations-seals' => Category::updateOrCreate(
                ['slug' => 'locations-seals'],
                ['name' => 'Locations & Seals', 'description' => 'Lokasi penyegelan Seven True Demons pada Heian Calamity.', 'sort_order' => 4]
            ),
        ];

        // 2. Entries (berdasarkan PDF Official Lore WIP)
        $entriesData = [
            // Characters
            [
                'category_slug' => 'characters',
                'title' => 'Elizabeth',
                'slug' => 'elizabeth',
                'subtitle' => 'Director of JHDD • The Puppet Master (Unofficial)',
                'aliases' => ['Director of JHDD', 'The Director', 'The Puppet Master'],
                'status_badge' => 'WIP',
                'summary' => 'Direktur JHDD yang tampak tenang dan dihormati, namun diam-diam mengejar kontrol absolut melalui Contract dengan Defamation Demon.',
                'body_markdown' => "Masa kecilnya dekat dengan Mia hingga persahabatan mereka retak di SMA. Ia memandang kebebasan manusia sebagai akar kekacauan dan menjadikan ketertiban absolut sebagai tujuan.",
                'metadata' => ['gender' => 'Female', 'nationality' => 'Japanese (WIP)', 'affiliation' => 'JHDD', 'contract' => 'Defamation Demon', 'horsemen_role' => 'Conquest'],
                'is_featured' => true,
            ],
            [
                'category_slug' => 'characters',
                'title' => 'Minamoto Mia',
                'slug' => 'minamoto-mia',
                'subtitle' => 'The True Protagonist (Unofficial)',
                'aliases' => ['Mia', 'The True Protagonist'],
                'status_badge' => 'WIP',
                'summary' => 'Mantan pekerja paruh waktu dan maid yang menjadi pusat konflik akhir SINBOUND serta antitesis ideologis Elizabeth.',
                'body_markdown' => "Menekankan empati, akuntabilitas, dan penebusan. Di klimaks Final Arc dihadapkan pada pilihan sulit terkait Elizabeth dan tujuh pengguna Contract.",
                'metadata' => ['gender' => 'Female', 'nationality' => 'Japanese (WIP)', 'occupation' => 'Maid / Former Part-Time Worker', 'affiliation' => 'None (Later involved with JHDD)'],
                'is_featured' => true,
            ],
            [
                'category_slug' => 'characters',
                'title' => 'Victoria von Krieg',
                'slug' => 'victoria-von-krieg',
                'subtitle' => 'The Horseman of War • DNSAP',
                'aliases' => ['The Horseman of War', 'The Conqueror of Europe', 'The Iron Sovereign'],
                'status_badge' => 'WIP',
                'summary' => 'Pemimpin nasionalis asal Jerman (DNSAP / Fourth Reich) yang memicu perang kontinental di Eropa sebelum dibunuh secara rahasia oleh Elizabeth.',
                'body_markdown' => "Kematiannya memicu runtuhnya rezim yang tersentralisasi pada dirinya dan membuka jalan bagi krisis Famine pasca-perang.",
                'metadata' => ['gender' => 'Female', 'nationality' => 'German', 'affiliation' => 'DNSAP, The Four Horsemen (War)'],
                'is_featured' => true,
            ],
            [
                'category_slug' => 'characters',
                'title' => 'Yekaterina Alexandrovna',
                'slug' => 'yekaterina-alexandrovna',
                'subtitle' => 'The Horseman of Death • The Pale Harbinger',
                'aliases' => ['The Horseman of Death', 'The Pale Harbinger'],
                'status_badge' => 'WIP',
                'summary' => 'Wanita Rusia yang bersumpah setia seumur hidup kepada Elizabeth setelah nyawanya diselamatkan; terkait halusinasi kematian dan eksekusi pelanggaran kontrak.',
                'body_markdown' => "Tetap manusia meski berasosiasi dengan makhluk kecil bertema kematian dan berperan dalam hukuman kematian mendadak pada One-Sided Contract System.",
                'metadata' => ['gender' => 'Female', 'nationality' => 'Russian', 'affiliation' => 'The Four Horsemen (Death), Elizabeth Faction (WIP)'],
                'is_featured' => false,
            ],
            [
                'category_slug' => 'characters',
                'title' => 'Minamoto no Akihiko',
                'slug' => 'minamoto-no-akihiko',
                'subtitle' => 'The Seven Sealer • Hero of the Heian Calamity',
                'aliases' => ['The Legendary Samurai', 'The Seven Sealer', 'The Child of the Eclipse'],
                'status_badge' => 'WIP',
                'summary' => 'Samurai era Heian yang lahir saat gerhana matahari total dan memimpin penyegelan Seven True Demons.',
                'body_markdown' => "Menyegel tiap Demon di lokasi dengan resonansi dosa yang sesuai karena Demon tidak bisa dimusnahkan permanen.",
                'metadata' => ['gender' => 'Male', 'nationality' => 'Japanese', 'affiliation' => 'Minamoto Clan (WIP)', 'weapon' => 'Katana'],
                'is_featured' => true,
            ],
            [
                'category_slug' => 'characters',
                'title' => 'Akira Hayashi',
                'slug' => 'akira-hayashi',
                'subtitle' => 'Protagonist of the Wrath Arc',
                'aliases' => ['The Wrath Contractor', 'Rookie Detective'],
                'status_badge' => 'WIP',
                'summary' => 'Polisi yang terlibat dengan JHDD saat menyelidiki pembunuhan misterius lalu membentuk Contract dengan Wrath Demon.',
                'body_markdown' => "Resonance-nya dipicu kemarahan atas ketidakadilan dan korupsi sistem hukum.",
                'metadata' => ['gender' => 'Male', 'nationality' => 'Japanese', 'sin_resonance' => 'Wrath', 'contract' => 'Wrath Demon'],
                'is_featured' => false,
            ],
            [
                'category_slug' => 'characters',
                'title' => 'Ren Takamori',
                'slug' => 'ren-takamori',
                'subtitle' => 'Protagonist of the Pride Arc',
                'aliases' => ['The Pride Contractor', "JHDD's Finest"],
                'status_badge' => 'WIP',
                'summary' => 'Agen JHDD berprestasi yang kepercayaan dirinya berubah menjadi arogansi hingga terikat Contract dengan Pride Demon.',
                'body_markdown' => "Memandang dirinya sendiri sebagai satu-satunya yang mampu memikul beban perlindungan Jepang.",
                'metadata' => ['gender' => 'Male', 'nationality' => 'Japanese', 'sin_resonance' => 'Pride', 'contract' => 'Pride Demon'],
                'is_featured' => false,
            ],
            [
                'category_slug' => 'characters',
                'title' => 'Aoi Mizuno',
                'slug' => 'aoi-mizuno',
                'subtitle' => 'Protagonist of the Lust Arc',
                'aliases' => ['The Lust Contractor', 'The Phantom Agent'],
                'status_badge' => 'WIP',
                'summary' => 'Agen intelijen penyamaran JHDD yang membentuk Contract dengan Lust Demon akibat kerinduan akan kepercayaan tulus.',
                'body_markdown' => "Resonance-nya berakar pada isolasi dan keaslian relasi, bukan sekadar hasrat fisik.",
                'metadata' => ['gender' => 'Female', 'nationality' => 'Japanese', 'sin_resonance' => 'Lust', 'contract' => 'Lust Demon'],
                'is_featured' => false,
            ],
            [
                'category_slug' => 'characters',
                'title' => 'Daichi Moriyama',
                'slug' => 'daichi-moriyama',
                'subtitle' => 'Protagonist of the Gluttony Arc',
                'aliases' => ['The Gluttony Contractor', 'The Knowledge Seeker'],
                'status_badge' => 'WIP',
                'summary' => 'Peneliti JHDD yang obsesinya pada pengetahuan membawanya pada Contract dengan Gluttony Demon.',
                'body_markdown' => "Kelaparan utamanya adalah informasi dan rahasia supernatural, bukan sekadar makanan.",
                'metadata' => ['gender' => 'Male', 'nationality' => 'Japanese', 'sin_resonance' => 'Gluttony', 'contract' => 'Gluttony Demon'],
                'is_featured' => false,
            ],
            [
                'category_slug' => 'characters',
                'title' => 'Haruto Shimizu',
                'slug' => 'haruto-shimizu',
                'subtitle' => 'Protagonist of the Greed Arc',
                'aliases' => ['The Greed Contractor', 'The Young Entrepreneur'],
                'status_badge' => 'WIP',
                'summary' => 'Pengusaha yang terseret perdagangan artefak Demon dan menerima Contract dengan Greed Demon karena takut kehilangan.',
                'body_markdown' => "Berawal dari trauma kemiskinan masa kecil dan keinginan menjaga kestabilan.",
                'metadata' => ['gender' => 'Male', 'nationality' => 'Japanese', 'sin_resonance' => 'Greed', 'contract' => 'Greed Demon'],
                'is_featured' => false,
            ],

            // Demons & Contracts
            [
                'category_slug' => 'demons-contracts',
                'title' => 'Defamation Demon',
                'slug' => 'defamation-demon',
                'subtitle' => 'Information & Perception Manipulation',
                'aliases' => [],
                'status_badge' => 'WIP',
                'summary' => 'Demon yang beroperasi lewat jaringan informasi global dan mendukung Elizabeth dalam memanipulasi persepsi kontrak.',
                'body_markdown' => "Membuat perjanjian satu sisi tampak adil dan saling menguntungkan bagi korban.",
                'metadata' => ['contractor' => 'Elizabeth'],
                'is_featured' => true,
            ],
            [
                'category_slug' => 'demons-contracts',
                'title' => "Elizabeth's One-Sided Contract System",
                'slug' => 'one-sided-contract-system',
                'subtitle' => 'Deceptive Control Mechanism',
                'aliases' => [],
                'status_badge' => 'WIP',
                'summary' => 'Sistem kontrak timpang di mana persepsi korban dimanipulasi Defamation Demon dan pelanggaran memicu kematian mendadak via Yekaterina.',
                'body_markdown' => "Mewujudkan ilusi pilihan bebas di bawah kontrol absolut.",
                'metadata' => ['architect' => 'Elizabeth', 'perception_support' => 'Defamation Demon', 'executioner' => 'Yekaterina Alexandrovna'],
                'is_featured' => false,
            ],
            [
                'category_slug' => 'demons-contracts',
                'title' => 'Seven True Demons',
                'slug' => 'seven-true-demons',
                'subtitle' => 'Wrath, Pride, Greed, Lust, Gluttony, Sloth, Envy',
                'aliases' => [],
                'status_badge' => 'WIP',
                'summary' => 'Manifestasi puncak Seven Deadly Sins yang disegel pada Heian Calamity dan mulai terbangun di era modern.',
                'body_markdown' => "Lahir dari akumulasi Sin Residue manusia, bukan berasal dari neraka atau agama tertentu.",
                'metadata' => ['count' => 7, 'origin' => 'Sin Residue'],
                'is_featured' => true,
            ],

            // Factions & Concepts
            [
                'category_slug' => 'factions-concepts',
                'title' => 'The Four Horsemen',
                'slug' => 'the-four-horsemen',
                'subtitle' => 'Conquest, War, Famine, Death',
                'aliases' => ['The Horsemen'],
                'status_badge' => 'WIP',
                'summary' => 'Kelompok konseptual dengan 3 perwakilan manusia (Elizabeth, Victoria, Yekaterina) dan 1 katastropi pasca-perang (Famine).',
                'body_markdown' => "Bukan organisasi empat anggota konvensional; Famine tidak memiliki perwakilan individu.",
                'metadata' => ['type' => 'Conceptual Group', 'leader' => 'Elizabeth (Conquest)'],
                'is_featured' => true,
            ],
            [
                'category_slug' => 'factions-concepts',
                'title' => 'The Five Human Corruptions',
                'slug' => 'the-five-human-corruptions',
                'subtitle' => 'Narcissism, Machiavellianism, Psychopathy, Sadism, Ignorance',
                'aliases' => ['The Five Corruptions'],
                'status_badge' => 'WIP',
                'summary' => 'Lima konsep degradasi psikologis dan moral untuk saga Mia; seluruh perwakilan karakternya masih TBA.',
                'body_markdown' => "Berbeda secara konseptual dari Seven True Demons.",
                'metadata' => ['count' => 5, 'protagonist' => 'Mia'],
                'is_featured' => false,
            ],
            [
                'category_slug' => 'factions-concepts',
                'title' => 'Japan Human Defense Department (JHDD)',
                'slug' => 'jhdd',
                'subtitle' => 'Covert Demon Containment Agency',
                'aliases' => ['JHDD'],
                'status_badge' => 'WIP',
                'summary' => 'Organisasi rahasia resmi pemerintah Jepang untuk menyelidiki dan menahan insiden Demon agar publik tidak panik.',
                'body_markdown' => "Dipimpin oleh Director Elizabeth.",
                'metadata' => ['director' => 'Elizabeth', 'country' => 'Japan'],
                'is_featured' => false,
            ],

            // Locations & Seals (Heian Calamity)
            [
                'category_slug' => 'locations-seals',
                'title' => 'Seven Seals Locations (Heian Calamity)',
                'slug' => 'seven-seals-locations',
                'subtitle' => 'Okinawa, Kyoto, Tokyo, Kabukichō, Osaka, Hokkaido, Yokohama',
                'aliases' => ['The Seven Seals'],
                'status_badge' => 'WIP',
                'summary' => 'Titik penyegelan Seven True Demons berdasarkan resonansi dosa masing-masing.',
                'body_markdown' => "- Wrath: Okinawa\n- Pride: Kyoto\n- Greed: Tokyo\n- Lust: Kabukichō\n- Gluttony: Osaka\n- Sloth: Hokkaido\n- Envy: Yokohama",
                'metadata' => [
                    'wrath' => 'Okinawa',
                    'pride' => 'Kyoto',
                    'greed' => 'Tokyo',
                    'lust' => 'Kabukichō',
                    'gluttony' => 'Osaka',
                    'sloth' => 'Hokkaido',
                    'envy' => 'Yokohama',
                ],
                'is_featured' => false,
            ],
        ];

        $entries = [];
        foreach ($entriesData as $data) {
            $categoryId = $categories[$data['category_slug']]->id;
            unset($data['category_slug']);

            $entries[$data['slug']] = Entry::updateOrCreate(
                ['slug' => $data['slug']],
                array_merge($data, [
                    'category_id' => $categoryId,
                    'published_at' => now(),
                    'created_by' => $admin->id,
                    'updated_by' => $admin->id,
                ])
            );
        }

        // 3. Relasi Antar-Entry
        $relations = [
            ['elizabeth', 'defamation-demon', 'Contracted With', 'Secret contract for perception and manipulation'],
            ['elizabeth', 'minamoto-mia', 'Former Childhood Best Friend', 'Ideological opposites: order vs redemption'],
            ['elizabeth', 'victoria-von-krieg', 'Assassinated / Ended Regime', 'Secretly killed Victoria, triggering regime collapse'],
            ['yekaterina-alexandrovna', 'elizabeth', 'Lifelong Oath', 'Swore to stay by Elizabeth after life was saved'],
            ['yekaterina-alexandrovna', 'one-sided-contract-system', 'Contract Executioner', 'Inflicts sudden death on contract violation'],
            ['akira-hayashi', 'elizabeth', 'Superior / Mentor', 'Director of JHDD'],
            ['ren-takamori', 'elizabeth', 'Superior / Mentor', 'Director of JHDD'],
            ['aoi-mizuno', 'elizabeth', 'Superior / Mentor', 'Director of JHDD'],
            ['daichi-moriyama', 'elizabeth', 'Organizational Authority', 'JHDD researcher'],
            ['haruto-shimizu', 'elizabeth', 'Investigated With', 'Connected during artifact trafficking inquiry'],
            ['minamoto-no-akihiko', 'seven-true-demons', 'Sealed In Heian Calamity', 'Led the Seven Seals campaign'],
        ];

        foreach ($relations as [$src, $tgt, $type, $notes]) {
            if (! isset($entries[$src], $entries[$tgt])) {
                continue;
            }
            EntryRelation::updateOrCreate(
                [
                    'source_entry_id' => $entries[$src]->id,
                    'target_entry_id' => $entries[$tgt]->id,
                    'relation_type' => $type,
                ],
                ['notes' => $notes]
            );
        }

        // 4. Timelines
        $timelines = [
            ['heian-calamity', 'The Heian Calamity & Seven Seals', 'Heian Period', 'Heian Era', 1, 'Minamoto no Akihiko menyegel Seven True Demons di tujuh lokasi.', $entries['minamoto-no-akihiko']->id],
            ['modern-era-jhdd', 'Modern Era & JHDD Formation', 'Modern Era', 'Modern', 2, 'Sin Residue meningkat pesat; segel melemah; JHDD dibentuk secara rahasia.', $entries['jhdd']->id],
            ['rise-of-victoria', 'The Rise of Victoria von Krieg', 'Modern Era', 'WIP', 3, 'Victoria naik lewat politik nasionalis dan memperluas perang ke Eropa.', $entries['victoria-von-krieg']->id],
            ['fall-of-war-famine', 'Fall of War & Famine Crisis', 'Post-War', 'WIP', 4, 'Kematian Victoria meruntuhkan rezimnya dan memicu krisis Famine di Eropa.', $entries['the-four-horsemen']->id],
            ['final-defamation-arc', 'Final Defamation Arc', 'Climax', 'WIP', 5, 'Konfrontasi kebebasan vs kontrol absolut dengan Mia dan Elizabeth di pusatnya.', $entries['elizabeth']->id],
        ];

        foreach ($timelines as [$slug, $title, $era, $yearLabel, $sort, $summary, $relatedId]) {
            Timeline::updateOrCreate(
                ['slug' => $slug],
                [
                    'title' => $title,
                    'era' => $era,
                    'year_label' => $yearLabel,
                    'sort_order' => $sort,
                    'summary' => $summary,
                    'description' => $summary,
                    'related_entry_id' => $relatedId,
                ]
            );
        }
    }
}