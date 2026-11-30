<?php

/*
|--------------------------------------------------------------------------
| Business Lines (6 operating units)
|--------------------------------------------------------------------------
|
| Static structured content (phase 1, no database). Bilingual values use
| ['en' => ..., 'id' => ...] and are resolved with the tr() helper.
|
*/

return [
    [
        'slug' => 'spfi',
        'code' => 'SPFI',
        'num' => '01',
        'name' => 'Sinar Pure Foods International',
        'location' => [
            'en' => 'Bitung, North Sulawesi',
            'id' => 'Bitung, Sulawesi Utara',
        ],
        'established' => '1991 / 1992',
        'img' => '/assets/images/Article/factory.webp',
        'short' => [
            'en' => 'Canned yellowfin & skipjack tuna, precooked skipjack loin, fishmeal, and tuna oil for global private label and domestic retail.',
            'id' => 'Tuna kaleng yellowfin & skipjack, precooked skipjack loin, fishmeal, dan minyak tuna untuk private label global dan ritel domestik.',
        ],
        'overview' => [
            'en' => 'Situated in Bitung on the northern coast of Sulawesi, PT Sinar Pure Foods International (SPFI) began operations in 1992 with a 100 tons/day tuna canning facility supported by 28 company-owned fishing vessels. For decades, SPFI has served as a trusted private-label manufacturer for leading household tuna brands in Australia and the United States across 211, 307, and 603 can sizes. Alongside its cannery, SPFI operates a fishmeal rendering plant, tuna oil extraction facility, and a newly expanded precooked skipjack loin line.',
            'id' => 'Berlokasi di Bitung, pesisir utara Sulawesi, PT Sinar Pure Foods International (SPFI) mulai beroperasi pada 1992 dengan kapasitas pengalengan tuna 100 ton/hari yang didukung 28 kapal penangkap milik perusahaan. Selama puluhan tahun, SPFI dipercaya sebagai produsen private label bagi merek tuna terkemuka di Australia dan Amerika Serikat dalam ukuran kaleng 211, 307, dan 603. Selain pabrik pengalengan, SPFI mengoperasikan fasilitas rendering (fishmeal), ekstraksi minyak tuna, serta lini baru precooked skipjack loin.',
        ],
        'metrics' => [
            [
                'value' => '100 Tons/Day',
                'label' => [
                    'en' => 'Canning Capacity',
                    'id' => 'Kapasitas Pengalengan',
                ],
            ],
            [
                'value' => '28 Vessels',
                'label' => [
                    'en' => 'Company Fishing Fleet',
                    'id' => 'Armada Kapal Milik Sendiri',
                ],
            ],
            [
                'value' => '211 · 307 · 603',
                'label' => [
                    'en' => 'Canning Formats',
                    'id' => 'Ukuran Kaleng',
                ],
            ],
            [
                'value' => '1992',
                'label' => [
                    'en' => 'Bitung Operations Start',
                    'id' => 'Awal Operasi di Bitung',
                ],
            ],
        ],
        'capabilities' => [
            'en' => [
                'Private Label / OEM canned tuna production for US, Australian, and global retail brands',
                'Commercial precooked skipjack loin supply line launched in 2024',
                'Domestic retail & food service brands: Isabella, Frabelle, Pantai Manado, and Tuna Royale (2026)',
                'Zero-waste integration via fishmeal rendering and tuna oil extraction facilities',
            ],
            'id' => [
                'Produksi Private Label / OEM tuna kaleng untuk merek ritel AS, Australia, dan global',
                'Lini pasokan precooked skipjack loin komersial yang diperluas pada 2024',
                'Merek ritel & food service domestik: Isabella, Frabelle, Pantai Manado, dan Tuna Royale (2026)',
                'Integrasi minim limbah melalui fasilitas fishmeal dan ekstraksi minyak tuna',
            ],
        ],
        'markets' => [
            'en' => 'United States, Australia, Global Private Label, Domestic Indonesia',
            'id' => 'Amerika Serikat, Australia, Private Label Global, Pasar Domestik Indonesia',
        ],
        'related_products' => [
            'isabella',
            'frabelle',
            'tuna-royale',
            'pantai-manado',
        ],
    ],
    [
        'slug' => 'tnj',
        'code' => 'TNJ',
        'num' => '02',
        'name' => 'Tilapia Nusantara Jaya',
        'location' => [
            'en' => 'Semarang, Central Java',
            'id' => 'Semarang, Jawa Tengah',
        ],
        'established' => 'Semarang Facility',
        'img' => '/assets/images/Upload/tilapia-factory.webp',
        'short' => [
            'en' => 'Modern aquaculture processing facility in Semarang producing export-grade frozen tilapia fillets at 15 tons/day capacity.',
            'id' => 'Fasilitas pengolahan budidaya modern di Semarang yang memproduksi fillet tilapia beku kelas ekspor berkapasitas 15 ton/hari.',
        ],
        'overview' => [
            'en' => 'Tilapia Nusantara Jaya operates a modern, high-hygiene processing facility in the heart of Semarang, Central Java. With a robust daily processing capacity of 15 tons of raw material, TNJ transforms freshly harvested aquaculture tilapia into consistently trimmed, clean-tasting frozen fillets tailored for international importers, retail chains, and HoReCa kitchens.',
            'id' => 'Tilapia Nusantara Jaya mengoperasikan fasilitas pengolahan modern berstandar higienitas tinggi di Semarang, Jawa Tengah. Dengan kapasitas pengolahan 15 ton bahan baku per hari, TNJ mengolah panen tilapia segar dari perikanan budidaya menjadi fillet tilapia beku berkualitas konsisten untuk pasar ekspor, jaringan ritel, dan dapur HoReCa.',
        ],
        'metrics' => [
            [
                'value' => '15 Tons/Day',
                'label' => [
                    'en' => 'Raw Material Capacity',
                    'id' => 'Kapasitas Bahan Baku/Hari',
                ],
            ],
            [
                'value' => 'Semarang',
                'label' => [
                    'en' => 'Central Java Plant',
                    'id' => 'Pabrik Jawa Tengah',
                ],
            ],
            [
                'value' => 'IQF Frozen',
                'label' => [
                    'en' => 'Fillet Processing',
                    'id' => 'Pengolahan Fillet Beku',
                ],
            ],
            [
                'value' => 'Export & Local',
                'label' => [
                    'en' => 'Market Coverage',
                    'id' => 'Jangkauan Pasar',
                ],
            ],
        ],
        'capabilities' => [
            'en' => [
                'Precision trimming and grading for skinless, boneless frozen tilapia fillets',
                'Strict cold-chain control from freshwater harvest to container loading',
                'Customizable glazing, portion sizing, and export carton packaging',
                'Serving both international white-fish buyers and domestic food service',
            ],
            'id' => [
                'Pemotongan dan grading presisi untuk fillet tilapia beku tanpa kulit dan duri',
                'Pengendalian rantai dingin ketat dari panen perairan tawar hingga muat kontainer',
                'Opsi glazing, ukuran porsi, dan kemasan karton ekspor sesuai permintaan mitra',
                'Melayani pembeli ekspor ikan daging putih maupun food service domestik',
            ],
        ],
        'markets' => [
            'en' => 'International Export Markets & Domestic Indonesia',
            'id' => 'Pasar Ekspor Internasional & Domestik Indonesia',
        ],
        'related_products' => [
            'fillet-tilapia',
        ],
    ],
    [
        'slug' => 'saul',
        'code' => 'SAUL',
        'num' => '03',
        'name' => 'Samudra Ulam Nusantara',
        'location' => [
            'en' => 'Indonesia Export Processing',
            'id' => 'Fasilitas Pengolahan Ekspor Indonesia',
        ],
        'established' => 'January 2023',
        'img' => '/assets/images/Upload/saku.webp',
        'short' => [
            'en' => 'Sustainable, carbon-neutral Indonesian handline tuna finished goods—saku, steaks, and poke—for US and global markets.',
            'id' => 'Produk tuna handline Indonesia yang berkelanjutan dan menuju netral karbon—saku, steak, dan poke—untuk pasar AS dan global.',
        ],
        'overview' => [
            'en' => 'Founded in January 2023 by seafood industry veterans and next-generation leaders, Samudra Ulam Nusantara (SAUL) exists to pioneer sustainable, carbon-neutral Indonesian handline tuna. By sourcing exclusively from vessels practicing responsible one-by-one fishing methods and actively minimizing carbon emissions, SAUL delivers sashimi-grade frozen raw tuna finished goods—including saku blocks, center-cut steaks, and poke cubes—to demanding buyers in the United States and worldwide.',
            'id' => 'Didirikan pada Januari 2023 oleh para praktisi berpengalaman dan talenta baru industri perikanan, Samudra Ulam Nusantara (SAUL) hadir dengan visi memproduksi tuna handline Indonesia yang berkelanjutan dan netral karbon. Dengan mengutamakan pengadaan dari kapal tangkap ramah lingkungan dan menekan emisi karbon, SAUL menghasilkan produk olahan tuna mentah beku bermutu tinggi—seperti saku, steak, dan poke—untuk pasar Amerika Serikat dan dunia.',
        ],
        'metrics' => [
            [
                'value' => 'Handline',
                'label' => [
                    'en' => 'Selective Catch Method',
                    'id' => 'Metode Tangkap Selektif',
                ],
            ],
            [
                'value' => 'Carbon-Neutral',
                'label' => [
                    'en' => 'Supply Chain Vision',
                    'id' => 'Visi Rantai Pasok',
                ],
            ],
            [
                'value' => 'Saku · Steak · Poke',
                'label' => [
                    'en' => 'Finished Tuna Cuts',
                    'id' => 'Potongan Tuna Siap Olah',
                ],
            ],
            [
                'value' => 'US & Global',
                'label' => [
                    'en' => 'Primary Export Focus',
                    'id' => 'Fokus Ekspor Utama',
                ],
            ],
        ],
        'capabilities' => [
            'en' => [
                'Full traceability to Indonesian one-by-one handline fishing vessels',
                'Ultra-low temperature freezing preserving vibrant color and firm texture',
                'Precision-cut Tuna Saku, Center-Cut Steaks, and Poke Cubes for retail & sushi dining',
                'Active carbon-reduction roadmap across sourcing and processing operations',
            ],
            'id' => [
                'Ketertelusuran penuh hingga ke kapal tangkap handline one-by-one Indonesia',
                'Pembekuan suhu ultra-rendah untuk menjaga warna alami dan tekstur padat',
                'Potongan presisi Tuna Saku, Steak, dan Poke untuk ritel & restoran Jepang/HoReCa',
                'Peta jalan penurunan emisi karbon aktif di sepanjang pengadaan dan pengolahan',
            ],
        ],
        'markets' => [
            'en' => 'United States, Japan, Europe & Global Food Service',
            'id' => 'Amerika Serikat, Jepang, Eropa & Food Service Global',
        ],
        'related_products' => [
            'tuna-saku-steak',
        ],
    ],
    [
        'slug' => 'bermata',
        'code' => 'BERMATA',
        'num' => '04',
        'name' => 'Berkat Matsya Nusantara',
        'location' => [
            'en' => 'Sidoarjo, East Java',
            'id' => 'Sidoarjo, Jawa Timur',
        ],
        'established' => 'East Java Facility',
        'img' => '/assets/images/Article/crab.webp',
        'short' => [
            'en' => 'Superior-quality pasteurized blue swimming crabmeat sourced from coastal communities for Canada and USA export markets.',
            'id' => 'Daging rajungan (blue swimming crabmeat) kualitas unggul dari komunitas nelayan lokal untuk pasar ekspor Kanada dan AS.',
        ],
        'overview' => [
            'en' => 'PT Berkat Matsya Nusantara (BERMATA), located in Sidoarjo, East Java, specializes in producing superior-quality blue swimming crabmeat. Working directly with local coastal fishing communities across Indonesia, BERMATA upholds stringent food safety, hand-picking precision, and sustainable crab sourcing standards—earning strong trust in Canada and the United States as its primary export destinations.',
            'id' => 'PT Berkat Matsya Nusantara (BERMATA) yang berlokasi di Sidoarjo, Jawa Timur, berfokus pada produksi daging rajungan (blue swimming crabmeat) kualitas unggul. Bekerja sama langsung dengan komunitas nelayan pesisir di berbagai daerah Indonesia, BERMATA menjaga standar keamanan pangan dan kualitas tertinggi dengan Kanada dan Amerika Serikat sebagai pasar ekspor utama.',
        ],
        'metrics' => [
            [
                'value' => 'Sidoarjo',
                'label' => [
                    'en' => 'East Java Facility',
                    'id' => 'Fasilitas Jawa Timur',
                ],
            ],
            [
                'value' => 'Canada & USA',
                'label' => [
                    'en' => 'Primary Export Markets',
                    'id' => 'Pasar Ekspor Utama',
                ],
            ],
            [
                'value' => '100% Wild',
                'label' => [
                    'en' => 'Blue Swimming Crab',
                    'id' => 'Rajungan Tangkap Lokal',
                ],
            ],
            [
                'value' => 'Community',
                'label' => [
                    'en' => 'Direct Coastal Sourcing',
                    'id' => 'Pengadaan Nelayan Lokal',
                ],
            ],
        ],
        'capabilities' => [
            'en' => [
                'Export-grade pasteurized blue swimming crabmeat (Jumbo Lump, Lump, Special, Claw)',
                'Direct partnerships with coastal crab fishermen supporting local livelihoods',
                'Strict shell-free inspection and microbiological quality control',
                'Export documentation and cold-chain compliance for North American importers',
            ],
            'id' => [
                'Daging rajungan pasteurisasi kelas ekspor (Jumbo Lump, Lump, Special, Claw)',
                'Kemitraan langsung dengan komunitas nelayan pesisir di berbagai wilayah Indonesia',
                'Inspeksi ketat bebas cangkang dan pengendalian mutu mikrobiologi',
                'Kepatuhan dokumen ekspor dan rantai dingin untuk importir Amerika Utara',
            ],
        ],
        'markets' => [
            'en' => 'Canada, United States & International Seafood Importers',
            'id' => 'Kanada, Amerika Serikat & Importir Seafood Internasional',
        ],
        'related_products' => [
            'blue-swimming-crabmeat',
        ],
    ],
    [
        'slug' => 'ulam-laut',
        'code' => 'ULAM LAUT',
        'num' => '05',
        'name' => 'Ulam Laut',
        'location' => [
            'en' => 'Archipelago-Wide Trading Network',
            'id' => 'Jaringan Perdagangan Se-Nusantara',
        ],
        'established' => 'Multi-City Network',
        'img' => '/assets/images/Upload/seafood.webp',
        'short' => [
            'en' => 'Extensive seafood trading and distribution network supplying fresh crab, lobster, octopus, and marine commodities across Indonesia.',
            'id' => 'Jaringan perdagangan dan distribusi seafood luas yang memasok kepiting, lobster, gurita, dan komoditas laut segar ke seluruh Indonesia.',
        ],
        'overview' => [
            'en' => 'Ulam Laut Nusantara operates an extensive multi-city seafood trading network spanning Indonesia’s key coastal and urban hubs. Specializing in sourcing and distributing a wide portfolio of fresh and frozen ocean commodities—including crab, lobster, octopus, and reef fish—Ulam Laut provides reliable, prompt fulfillment for restaurant groups, hotels, seafood retailers, and commercial buyers.',
            'id' => 'Ulam Laut Nusantara menjalankan jaringan perdagangan hasil laut yang menjangkau berbagai kota di Indonesia. Dengan keahlian dalam pengadaan dan distribusi beragam komoditas laut segar maupun beku—termasuk kepiting, lobster, gurita, dan ikan pilihan—Ulam Laut memastikan pengiriman yang andal dan tepat waktu bagi restoran, hotel, peritel, dan pelaku usaha kuliner.',
        ],
        'metrics' => [
            [
                'value' => 'Multi-City',
                'label' => [
                    'en' => 'Indonesian Network',
                    'id' => 'Jaringan Kota Indonesia',
                ],
            ],
            [
                'value' => 'Full Range',
                'label' => [
                    'en' => 'Crab · Lobster · Octopus',
                    'id' => 'Kepiting · Lobster · Gurita',
                ],
            ],
            [
                'value' => 'HoReCa & Retail',
                'label' => [
                    'en' => 'Commercial Focus',
                    'id' => 'Fokus Komersial',
                ],
            ],
            [
                'value' => 'Cold Chain',
                'label' => [
                    'en' => 'Prompt Fulfillment',
                    'id' => 'Distribusi Cepat & Segar',
                ],
            ],
        ],
        'capabilities' => [
            'en' => [
                'Multi-species marine sourcing from trusted landing ports across the archipelago',
                'Consistent supply contracts for hotels, restaurants, and modern seafood retailers',
                'Custom grading and fresh/frozen handling tailored to kitchen specifications',
                'Integrated logistics connecting Eastern Indonesia waters to major metropolitan centers',
            ],
            'id' => [
                'Pengadaan multi-spesies hasil laut dari sentra pendaratan terpercaya di Nusantara',
                'Kontrak pasokan konsisten bagi hotel, restoran, dan peritel seafood modern',
                'Sortasi ukuran dan penanganan segar/beku sesuai spesifikasi dapur mitra',
                'Logistik terpadu menghubungkan perairan timur Indonesia ke kota-kota besar',
            ],
        ],
        'markets' => [
            'en' => 'Jakarta, Bali, Major Indonesian Cities & Regional Buyers',
            'id' => 'Jakarta, Bali, Kota Besar Indonesia & Pembeli Regional',
        ],
        'related_products' => [
            'pilihan-seafood-nusantara',
        ],
    ],
    [
        'slug' => 'uan',
        'code' => 'UAN',
        'num' => '06',
        'name' => 'Ulam Armada Nusantara',
        'location' => [
            'en' => 'Indonesian Fishing Grounds',
            'id' => 'Wilayah Perairan Indonesia',
        ],
        'established' => 'Integrated Capture Fleet',
        'img' => '/assets/images/Article/fishermen.webp',
        'short' => [
            'en' => 'Sustainable fishing fleet of purse seine, handline, and support vessels harvesting skipjack and yellowfin tuna responsibly.',
            'id' => 'Armada kapal penangkap purse seine, handline, dan kapal pendukung untuk cakalang dan yellowfin secara berkelanjutan.',
        ],
        'overview' => [
            'en' => 'Ulam Armada Nusantara (UAN) serves as the upstream capture backbone of the Nusantara Fisheries group. Operating a fleet of purse seine vessels, selective handline catch vessels, and dedicated support vessels, UAN harvests skipjack and small yellowfin tuna with a firm commitment to sustainable fishery management—protecting fish stocks so future generations can thrive from Indonesia’s oceans.',
            'id' => 'Ulam Armada Nusantara (UAN) merupakan tulang punggung hulu penangkapan dalam grup Nusantara Fisheries. Mengoperasikan armada kapal purse seine, kapal handline selektif, serta kapal pendukung, UAN menangkap ikan cakalang (skipjack) dan yellowfin dengan mengutamakan praktik perikanan berkelanjutan demi menjaga kelestarian stok ikan bagi generasi mendatang.',
        ],
        'metrics' => [
            [
                'value' => 'Skipjack & YFT',
                'label' => [
                    'en' => 'Target Pelagic Species',
                    'id' => 'Spesies Pelagis Utama',
                ],
            ],
            [
                'value' => 'Purse Seine',
                'label' => [
                    'en' => '& Handline Vessels',
                    'id' => '& Kapal Handline',
                ],
            ],
            [
                'value' => 'Full Traceability',
                'label' => [
                    'en' => 'Vessel-to-Plant',
                    'id' => 'Kapal ke Pabrik',
                ],
            ],
            [
                'value' => 'Sustainable',
                'label' => [
                    'en' => 'Ocean Stewardship',
                    'id' => 'Pelestarian Stok Laut',
                ],
            ],
        ],
        'capabilities' => [
            'en' => [
                'Integrated vessel-to-cannery raw material supply guaranteeing freshness and traceability',
                'Strict adherence to Dolphin Safe, MSC-aligned, and regulatory fishing standards',
                'On-board chilling and rapid offloading protocols to preserve Grade-A fish quality',
                'Crew safety, ethical labor practices, and responsible maritime operations',
            ],
            'id' => [
                'Pasokan bahan baku terintegrasi dari kapal ke pabrik demi kesegaran dan ketertelusuran',
                'Kepatuhan ketat terhadap standar Dolphin Safe, prinsip MSC, dan regulasi perikanan',
                'Protokol pendinginan di atas kapal dan pembongkaran cepat untuk menjaga mutu Grade-A',
                'Keselamatan awak kapal, praktik kerja etis, dan operasi maritim bertanggung jawab',
            ],
        ],
        'markets' => [
            'en' => 'Upstream Supply for Nusantara Fisheries Processing Facilities',
            'id' => 'Pasokan Hulu untuk Fasilitas Pengolahan Nusantara Fisheries',
        ],
        'related_products' => [
            'tuna-saku-steak',
            'isabella',
            'frabelle',
        ],
    ],
];
