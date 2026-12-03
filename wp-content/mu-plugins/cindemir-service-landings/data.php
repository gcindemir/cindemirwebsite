<?php
/**
 * Catalog, redirects, noindex list, and homepage link map.
 */

defined( 'ABSPATH' ) || exit;

/**
 * @return array<string, array<string, array<string, string>>>
 */
function cindemir_svc_catalog(): array {
	return array(
		'tazminat' => array(
			'tr' => array(
				'path'      => '/tazminat-hukuku/',
				'slug'      => 'tazminat-hukuku',
				'title'     => 'Tazminat hukuku: trafik, iş ve otel kazaları',
				'seo_title' => 'Tazminat Hukuku Avukatı İstanbul | Trafik, İş, Otel Kazası',
				'meta'      => 'İstanbul’da trafik, iş ve otel kazaları ile yaralanma ve ölüm tazminatı. Delil, sigorta ve dava sürecinde hukuki destek.',
			),
			'en' => array(
				'path'      => '/en/compensation-law/',
				'slug'      => 'compensation-law',
				'title'     => 'Personal injury and compensation in Türkiye',
				'seo_title' => 'Personal Injury Lawyer Istanbul | Traffic, Workplace, Hotel Accidents',
				'meta'      => 'Compensation claims in Istanbul for traffic, workplace and hotel accidents, including fatal cases and claims by foreign visitors.',
			),
			'ru' => array(
				'path'      => '/ru/vozmeshchenie-ushcherba/',
				'slug'      => 'vozmeshchenie-ushcherba',
				'title'     => 'Возмещение вреда: ДТП, работа и отели в Турции',
				'seo_title' => 'Возмещение вреда в Стамбуле | ДТП, работа, отель',
				'meta'      => 'Требования о возмещении вреда после ДТП, несчастных случаев на работе и в отелях Турции, включая дела со смертельным исходом.',
			),
		),
		'tenfiz'   => array(
			'tr' => array(
				'path'      => '/tanima-tenfiz/',
				'slug'      => 'tanima-tenfiz',
				'title'     => 'Yabancı mahkeme ve hakem kararlarının tanınması ve tenfizi',
				'seo_title' => 'Tanıma ve Tenfiz Avukatı | Yabancı İlâm ve Tahkim',
				'meta'      => '5718 sayılı MÖHUK uyarınca yabancı mahkeme ve hakem kararlarının Türkiye’de tanınması ve tenfizi. Tahkim ve icra aşamaları.',
			),
			'en' => array(
				'path'      => '/en/recognition-enforcement/',
				'slug'      => 'recognition-enforcement',
				'title'     => 'Recognition and enforcement of foreign judgments in Türkiye',
				'seo_title' => 'Recognition and Enforcement Lawyer Türkiye | Foreign Judgments',
				'meta'      => 'Recognition and enforcement of foreign court judgments and arbitral awards in Türkiye under Law No. 5718 and the New York Convention.',
			),
			'ru' => array(
				'path'      => '/ru/priznanie-i-ispolnenie/',
				'slug'      => 'priznanie-i-ispolnenie',
				'title'     => 'Признание и исполнение иностранных решений в Турции',
				'seo_title' => 'Признание и исполнение иностранных решений | Турция',
				'meta'      => 'Признание и исполнение иностранных судебных и арбитражных решений в Турции по закону № 5718 и Нью-Йоркской конвенции.',
			),
		),
		'mohuk'    => array(
			'tr' => array(
				'path'      => '/milletlerarasi-ozel-hukuk/',
				'slug'      => 'milletlerarasi-ozel-hukuk',
				'title'     => 'Milletlerarası özel hukuk ve sınır ötesi uyuşmazlıklar',
				'seo_title' => 'Milletlerarası Özel Hukuk Avukatı | Yetki ve Uygulanacak Hukuk',
				'meta'      => 'Yabancılık unsuru taşıyan uyuşmazlıklarda yetkili mahkeme, uygulanacak hukuk, CISG ve milletlerarası tahkim.',
			),
			'en' => array(
				'path'      => '/en/private-international-law/',
				'slug'      => 'private-international-law',
				'title'     => 'Private international law and cross-border disputes',
				'seo_title' => 'Private International Law Lawyer Türkiye | Jurisdiction',
				'meta'      => 'Jurisdiction, applicable law, CISG and international arbitration in cross-border disputes connected with Türkiye.',
			),
			'ru' => array(
				'path'      => '/ru/mezhdunarodnoe-chastnoe-pravo/',
				'slug'      => 'mezhdunarodnoe-chastnoe-pravo',
				'title'     => 'Международное частное право и трансграничные споры',
				'seo_title' => 'Международное частное право | Турция, применимое право',
				'meta'      => 'Подсудность, применимое право, CISG и международный арбитраж по спорам, связанным с Турцией.',
			),
		),
		'yabancilar' => array(
			'tr' => array(
				'path'      => '/yabancilar-hukuku/',
				'slug'      => 'yabancilar-hukuku',
				'title'     => 'Yabancılar hukuku: sınır dışı, giriş yasağı ve vatandaşlık',
				'seo_title' => 'Yabancılar Hukuku Avukatı | Sınır Dışı ve Vatandaşlık',
				'meta'      => 'Sınır dışı etme, giriş yasağı, uluslararası koruma ve vatandaşlık reddine karşı iptal davaları. İstanbul’da yabancılar hukuku.',
			),
			'en' => array(
				'path'      => '/en/immigration-deportation/',
				'slug'      => 'immigration-deportation',
				'title'     => 'Immigration and deportation law in Türkiye',
				'seo_title' => 'Deportation and Immigration Lawyer Türkiye | Entry Bans',
				'meta'      => 'Deportation, entry bans, international protection and citizenship-refusal cases for foreigners in Türkiye.',
			),
			'ru' => array(
				'path'      => '/ru/inostrancy-deportaciya/',
				'slug'      => 'inostrancy-deportaciya',
				'title'     => 'Право иностранцев: депортация и запрет на въезд',
				'seo_title' => 'Депортация и миграционное право Турции | Адвокат',
				'meta'      => 'Депортация, запрет на въезд, международная защита и споры об отказе в гражданстве Турции.',
			),
		),
		'sirket'   => array(
			'tr' => array(
				'path'      => '/sirketler-hukuku/',
				'slug'      => 'sirketler-hukuku',
				'title'     => 'Şirketler hukuku ve ticari alacakların tahsili',
				'seo_title' => 'Şirket ve Alacak Avukatı İstanbul | Kuruluş, İcra',
				'meta'      => 'Türkiye’de şirket kuruluşu, pay devri, ticari sözleşmeler ve yabancı şirketlerin alacaklarının tahsili.',
			),
			'en' => array(
				'path'      => '/en/company-debt-collection/',
				'slug'      => 'company-debt-collection',
				'title'     => 'Company law and commercial debt collection in Türkiye',
				'seo_title' => 'Company Formation and Debt Collection Lawyer Türkiye',
				'meta'      => 'Company formation, share transfers and commercial debt recovery in Türkiye for foreign and local businesses.',
			),
			'ru' => array(
				'path'      => '/ru/kompanii-vzyskanie/',
				'slug'      => 'kompanii-vzyskanie',
				'title'     => 'Корпоративное право и взыскание долгов в Турции',
				'seo_title' => 'Создание компании и взыскание долгов | Турция',
				'meta'      => 'Учреждение компании, передача долей и взыскание коммерческой задолженности в Турции.',
			),
		),
		'kripto'   => array(
			'tr' => array(
				'path'      => '/kripto-varliklar/',
				'slug'      => 'kripto-varliklar',
				'title'     => 'Kripto varlıklar ve dijital ekonomi uyuşmazlıkları',
				'seo_title' => 'Kripto Varlık Avukatı | 7518, Platform ve Dolandırıcılık',
				'meta'      => '7518 sayılı kanun, kripto varlık hizmet sağlayıcıları, platform uyuşmazlıkları ve kripto dolandırıcılığı dosyaları.',
			),
			'en' => array(
				'path'      => '/en/crypto-assets/',
				'slug'      => 'crypto-assets',
				'title'     => 'Crypto-assets and digital-economy disputes in Türkiye',
				'seo_title' => 'Crypto-Asset Lawyer Türkiye | Law 7518 and Fraud Claims',
				'meta'      => 'Turkish crypto-asset regulation (Law No. 7518), platform disputes and fraud claims involving digital assets.',
			),
			'ru' => array(
				'path'      => '/ru/kryptoaktivy/',
				'slug'      => 'kryptoaktivy',
				'title'     => 'Криптоактивы и споры цифровой экономики в Турции',
				'seo_title' => 'Криптоактивы в Турции | Закон 7518 и мошенничество',
				'meta'      => 'Регулирование криптоактивов в Турции (закон № 7518), споры с платформами и дела о мошенничестве.',
			),
		),
		'ceza'     => array(
			'tr' => array(
				'path'      => '/ceza-hukuku/',
				'slug'      => 'ceza-hukuku',
				'title'     => 'Yabancılık unsuru taşıyan ceza soruşturma ve davaları',
				'seo_title' => 'Ceza Avukatı İstanbul | Yabancı Unsur, Interpol, İade',
				'meta'      => 'Havalimanı ve sınır soruşturmaları, uyuşturucu, Interpol, iade ve yabancıların ceza yargılamasında müdafilik.',
			),
			'en' => array(
				'path'      => '/en/criminal-law/',
				'slug'      => 'criminal-law',
				'title'     => 'Criminal defence in cases with a foreign element',
				'seo_title' => 'Criminal Lawyer Istanbul | Interpol, Extradition, Border Cases',
				'meta'      => 'Criminal defence in Türkiye for investigations with a foreign element, including Interpol, extradition and border cases.',
			),
			'ru' => array(
				'path'      => '/ru/ugolovnoe-pravo/',
				'slug'      => 'ugolovnoe-pravo',
				'title'     => 'Уголовная защита по делам с иностранным элементом',
				'seo_title' => 'Уголовный адвокат Стамбул | Interpol, выдача, граница',
				'meta'      => 'Защита по уголовным делам в Турции с иностранным элементом: граница, Interpol, выдача и международный оборот наркотиков.',
			),
		),
	);
}

/**
 * @return array<string, array<string, string>>
 */
function cindemir_svc_hubs(): array {
	return array(
		'tr' => array(
			'hub'     => '/hizmetlerimiz/',
			'contact' => '/iletisim/',
			'home'    => '/',
		),
		'en' => array(
			'hub'     => '/en/services/',
			'contact' => '/en/cindemir-law-office-contact/',
			'home'    => '/en/',
		),
		'ru' => array(
			'hub'     => '/ru/services-ru/',
			'contact' => '/ru/contact-ru/',
			'home'    => '/ru/',
		),
	);
}

/**
 * Exact homepage <h3> / <li> text => landing path.
 *
 * @return array<string, array<string, string>>
 */
function cindemir_svc_homepage_links(): array {
	return array(
		'tr' => array(
			'Tazminat Hukuku' => '/tazminat-hukuku/',
			'Trafik kazalarından doğan tazminat' => '/tazminat-hukuku/',
			'İş kazalarından doğan tazminat' => '/tazminat-hukuku/',
			'Otel ve turizm kazaları' => '/tazminat-hukuku/',
			'Tıbbi uygulama hatalarından doğan tazminat' => '/tazminat-hukuku/',
			'Yaralanma ve iş göremezlikten doğan zararlar' => '/tazminat-hukuku/',
			'Ölüm hâlinde destekten yoksun kalma ve manevi tazminat' => '/tazminat-hukuku/',
			'Tenfiz, Milletlerarası Tahkim ve Sınır Ötesi Uyuşmazlıklar' => '/tanima-tenfiz/',
			'Yabancı mahkeme kararlarının tanınması ve tenfizi' => '/tanima-tenfiz/',
			'Yabancı hakem kararlarının tanınması ve tenfizi' => '/tanima-tenfiz/',
			'Milletlerarası ticari tahkim' => '/tanima-tenfiz/',
			'Sınır ötesi ticari uyuşmazlıklar' => '/milletlerarasi-ozel-hukuk/',
			'Uluslararası mal satımı ve CISG uyuşmazlıkları' => '/milletlerarasi-ozel-hukuk/',
			'Yabancılık unsuru taşıyan uyuşmazlıklarda hakemlik' => '/tanima-tenfiz/',
			'Yabancılar, Aile ve Miras Hukuku' => '/yabancilar-hukuku/',
			'Milletlerarası nitelikteki miras davaları' => '/yabancilar-hukuku/',
			'Milletlerarası nitelikteki soybağı davaları' => '/yabancilar-hukuku/',
			'Sınır dışı etme kararları ve Türkiye’ye giriş yasakları' => '/yabancilar-hukuku/',
			'Vatandaşlık başvurusunun reddine karşı iptal davaları' => '/yabancilar-hukuku/',
			'Adli sicil belgesi ve apostil işlemleri' => '/yabancilar-hukuku/',
			'Milletlerarası boşanma ve aile hukuku davaları' => '/yabancilar-hukuku/',
			'Yabancılık unsuru taşıyan miras ve tereke işlemleri' => '/yabancilar-hukuku/',
			'Ticaret, Şirketler ve Yatırım' => '/sirketler-hukuku/',
			'Türkiye’de şirket kuruluşu' => '/sirketler-hukuku/',
			'Şirket ortaklığı ve pay devirleri' => '/sirketler-hukuku/',
			'Ticari sözleşmelerin hazırlanması ve incelenmesi' => '/sirketler-hukuku/',
			'Ticari alacakların tahsili ve icra takibi' => '/sirketler-hukuku/',
			'Gayrimenkul alımı ve tapu işlemleri' => '/sirketler-hukuku/',
			'Kripto varlıklar ve dijital ekonomi mevzuatı' => '/kripto-varliklar/',
			'Ceza Hukuku ve Ceza Yargılaması' => '/ceza-hukuku/',
			'Yabancılık unsuru taşıyan ceza soruşturma ve kovuşturmaları' => '/ceza-hukuku/',
			'Uluslararası uyuşturucu ticaretiyle bağlantılı ceza davaları' => '/ceza-hukuku/',
			'Şüpheli ve sanık müdafiliği' => '/ceza-hukuku/',
			'Suçtan zarar gören kişiler adına ceza sürecinin takibi' => '/ceza-hukuku/',
			'Gözaltı, tutuklama, tutukluluğun incelenmesi ve adli kontrol süreçleri' => '/ceza-hukuku/',
			'Havalimanı, liman, gümrük ve sınır kapılarındaki olaylarla bağlantılı ceza soruşturmaları' => '/ceza-hukuku/',
			'Uluslararası ticaret ve sınır ötesi işlemlerle bağlantılı suç iddiaları' => '/ceza-hukuku/',
			'Kripto varlıklar, dijital işlemler ve çevrimiçi faaliyetlerle bağlantılı ceza soruşturmaları' => '/ceza-hukuku/',
			'Tutuklu veya hükümlü kişilerle cezaevinde avukat görüşmeleri ve ziyaretler' => '/ceza-hukuku/',
			'Uluslararası adli yardımlaşma, Interpol ve iade süreçleri' => '/ceza-hukuku/',
		),
		'en' => array(
			'Compensation and Personal Injury' => '/en/compensation-law/',
			'Compensation claims arising from road traffic accidents' => '/en/compensation-law/',
			'Compensation claims arising from workplace accidents' => '/en/compensation-law/',
			'Hotel and tourism accidents' => '/en/compensation-law/',
			'Claims arising from medical malpractice' => '/en/compensation-law/',
			'Losses arising from bodily injury and inability to work' => '/en/compensation-law/',
			'Loss of support and non-pecuniary damages in fatal cases' => '/en/compensation-law/',
			'Recognition and Enforcement, International Arbitration and Cross-Border Disputes' => '/en/recognition-enforcement/',
			'Recognition and enforcement of foreign court judgments' => '/en/recognition-enforcement/',
			'Recognition and enforcement of foreign arbitral awards' => '/en/recognition-enforcement/',
			'International commercial arbitration' => '/en/recognition-enforcement/',
			'Cross-border commercial disputes' => '/en/private-international-law/',
			'International sale of goods and CISG disputes' => '/en/private-international-law/',
			'Acting as arbitrator in disputes involving a foreign element' => '/en/recognition-enforcement/',
			'Foreigners, Family and Inheritance Law' => '/en/immigration-deportation/',
			'International inheritance disputes' => '/en/immigration-deportation/',
			'International parentage disputes' => '/en/immigration-deportation/',
			'Deportation decisions and entry bans to Türkiye' => '/en/immigration-deportation/',
			'Annulment actions against refusals of citizenship applications' => '/en/immigration-deportation/',
			'Criminal record certificates and apostille procedures' => '/en/immigration-deportation/',
			'International divorce and family-law disputes' => '/en/immigration-deportation/',
			'Cross-border inheritance and estate matters' => '/en/immigration-deportation/',
			'Commercial, Corporate and Investment Matters' => '/en/company-debt-collection/',
			'Company formation in Türkiye' => '/en/company-debt-collection/',
			'Shareholder matters and share transfers' => '/en/company-debt-collection/',
			'Drafting and review of commercial contracts' => '/en/company-debt-collection/',
			'Debt Collection in Turkey' => '/en/company-debt-collection/',
			'Real estate purchases and title-deed matters' => '/en/company-debt-collection/',
			'Crypto-assets and digital-economy regulation' => '/en/crypto-assets/',
			'Criminal Law and Criminal Proceedings' => '/en/criminal-law/',
			'Criminal investigations and prosecutions involving an international element' => '/en/criminal-law/',
			'Criminal cases involving international drug trafficking allegations' => '/en/criminal-law/',
			'Defence of suspects and accused persons' => '/en/criminal-law/',
			'Representation of injured parties in criminal proceedings' => '/en/criminal-law/',
			'Arrest, detention, detention review and judicial-control proceedings' => '/en/criminal-law/',
			'Criminal investigations concerning incidents at airports, seaports, customs points and border crossings' => '/en/criminal-law/',
			'Alleged offences connected with international trade and cross-border transactions' => '/en/criminal-law/',
			'Criminal investigations involving crypto-assets, digital transactions and online activity' => '/en/criminal-law/',
			'Lawyer-client meetings with detained or imprisoned persons and prison visits' => '/en/criminal-law/',
			'International legal assistance, Interpol matters and extradition proceedings' => '/en/criminal-law/',
		),
		'ru' => array(
			'Возмещение вреда' => '/ru/vozmeshchenie-ushcherba/',
			'Требования о возмещении вреда, причинённого ДТП' => '/ru/vozmeshchenie-ushcherba/',
			'Требования о возмещении вреда в связи с несчастными случаями на производстве' => '/ru/vozmeshchenie-ushcherba/',
			'Происшествия в отелях и туристической сфере' => '/ru/vozmeshchenie-ushcherba/',
			'Требования, связанные с врачебными ошибками' => '/ru/vozmeshchenie-ushcherba/',
			'Ущерб в связи с травмой и утратой трудоспособности' => '/ru/vozmeshchenie-ushcherba/',
			'Утрата содержания и моральный вред в случае смерти' => '/ru/vozmeshchenie-ushcherba/',
			'Признание и исполнение, международный арбитраж и трансграничные споры' => '/ru/priznanie-i-ispolnenie/',
			'Признание и исполнение иностранных судебных решений' => '/ru/priznanie-i-ispolnenie/',
			'Признание и исполнение иностранных арбитражных решений' => '/ru/priznanie-i-ispolnenie/',
			'Международный коммерческий арбитраж' => '/ru/priznanie-i-ispolnenie/',
			'Трансграничные коммерческие споры' => '/ru/mezhdunarodnoe-chastnoe-pravo/',
			'Международная купля-продажа товаров и споры по CISG' => '/ru/mezhdunarodnoe-chastnoe-pravo/',
			'Выполнение функций арбитра в спорах с иностранным элементом' => '/ru/priznanie-i-ispolnenie/',
			'Право иностранцев, семейное и наследственное право' => '/ru/inostrancy-deportaciya/',
			'Международные наследственные споры' => '/ru/inostrancy-deportaciya/',
			'Международные споры об установлении происхождения ребёнка' => '/ru/inostrancy-deportaciya/',
			'Решения о депортации и запреты на въезд в Турцию' => '/ru/inostrancy-deportaciya/',
			'Иски об отмене решений об отказе в предоставлении гражданства' => '/ru/inostrancy-deportaciya/',
			'Справки о несудимости и процедуры апостилирования' => '/ru/inostrancy-deportaciya/',
			'Международные споры о разводе и семейных правоотношениях' => '/ru/inostrancy-deportaciya/',
			'Трансграничные наследственные дела и вопросы управления наследственной массой' => '/ru/inostrancy-deportaciya/',
			'Торговля, компании и инвестиции' => '/ru/kompanii-vzyskanie/',
			'Создание компании в Турции' => '/ru/kompanii-vzyskanie/',
			'Вопросы участия в компаниях и передачи долей' => '/ru/kompanii-vzyskanie/',
			'Подготовка и анализ коммерческих договоров' => '/ru/kompanii-vzyskanie/',
			'Взыскание долгов в Турции' => '/ru/kompanii-vzyskanie/',
			'Приобретение недвижимости и регистрация прав собственности' => '/ru/kompanii-vzyskanie/',
			'Криптоактивы и регулирование цифровой экономики' => '/ru/kryptoaktivy/',
			'Уголовное право и уголовное судопроизводство' => '/ru/ugolovnoe-pravo/',
			'Уголовные расследования и судебные разбирательства с иностранным элементом' => '/ru/ugolovnoe-pravo/',
			'Уголовные дела, связанные с международным оборотом наркотиков' => '/ru/ugolovnoe-pravo/',
			'Защита подозреваемых и обвиняемых' => '/ru/ugolovnoe-pravo/',
			'Представительство потерпевших в уголовном процессе' => '/ru/ugolovnoe-pravo/',
			'Задержание, арест, пересмотр содержания под стражей и судебный контроль' => '/ru/ugolovnoe-pravo/',
			'Уголовные расследования по происшествиям в аэропортах, морских портах, таможенных пунктах и на границе' => '/ru/ugolovnoe-pravo/',
			'Обвинения в преступлениях, связанных с международной торговлей и трансграничными операциями' => '/ru/ugolovnoe-pravo/',
			'Уголовные расследования, связанные с криптоактивами, цифровыми операциями и деятельностью в интернете' => '/ru/ugolovnoe-pravo/',
			'Свидания адвоката с задержанными и осуждёнными, посещение мест лишения свободы' => '/ru/ugolovnoe-pravo/',
			'Международная правовая помощь, дела Interpol и процедуры выдачи' => '/ru/ugolovnoe-pravo/',
		),
	);
}

/**
 * Hub H2 headings on /hizmetlerimiz/ and translations.
 *
 * @return array<string, array<string, string>>
 */
function cindemir_svc_hub_heading_links(): array {
	return array(
		'tr' => array(
			'Tazminat hukuku' => '/tazminat-hukuku/',
			'Tanıma, tenfiz ve milletlerarası tahkim' => '/tanima-tenfiz/',
			'Yabancılar, aile ve miras hukuku' => '/yabancilar-hukuku/',
			'Ticaret, şirketler ve yatırım' => '/sirketler-hukuku/',
			'Ceza hukuku ve ceza yargılaması' => '/ceza-hukuku/',
		),
		'en' => array(
			'Personal injury and compensation' => '/en/compensation-law/',
			'Recognition, enforcement and international arbitration' => '/en/recognition-enforcement/',
			'Immigration, family and inheritance' => '/en/immigration-deportation/',
			'Commercial, corporate and investment matters' => '/en/company-debt-collection/',
			'Criminal defence and representation' => '/en/criminal-law/',
		),
		'ru' => array(
			'Возмещение вреда жизни и здоровью' => '/ru/vozmeshchenie-ushcherba/',
			'Признание и исполнение иностранных решений, международный арбитраж' => '/ru/priznanie-i-ispolnenie/',
			'Правовое положение иностранцев, семейное и наследственное право' => '/ru/inostrancy-deportaciya/',
			'Коммерческое право, компании и инвестиции' => '/ru/kompanii-vzyskanie/',
			'Защита и представительство по уголовным делам' => '/ru/ugolovnoe-pravo/',
		),
	);
}

/**
 * 301 map: request path (no trailing slash) => destination path.
 *
 * @return array<string, string>
 */
function cindemir_svc_redirects(): array {
	return array(
		'/olumlu-ve-yaralanmali-trafik-kazalarinda-tazminat-2' => '/olumlu-ve-yaralanmali-trafik-kazalarinda-tazminat/',
		'/en/foreigners-and-international-protection-in-turkey-2' => '/en/foreigners-and-international-protection-in-turkey/',
		'/3210-2' => '/escrow-ve-oyun-hesabi-transferi/',
		'/en/2433-2' => '/en/liaison-office-establishment-in-turkey/',
	);
}

/**
 * Pretty slug => existing post_name, so the 301 target 200s without a WP-admin slug change.
 *
 * @return array<string, string>
 */
function cindemir_svc_pretty_aliases(): array {
	return array(
		'/escrow-ve-oyun-hesabi-transferi' => '3210-2',
		'/en/liaison-office-establishment-in-turkey' => '2433-2',
	);
}

/**
 * Thin/near-duplicate posts: noindex + canonical to a stronger URL.
 *
 * @return array<string, string> post_name or path key => canonical path
 */
function cindemir_svc_noindex_canonical(): array {
	$tenfiz = '/tanima-tenfiz/';
	$tenfiz_en = '/en/recognition-enforcement/';

	$tr_templates = array(
		'polonya-mahkeme-kararlarinin-taninmasi-ve-tenfizi',
		'ozbekistan-mahkeme-kararlarinin-taninmasi-ve-tenfizi',
		'kirgizistan-cumhuriyeti-mahkeme-kararlarinin-taninmasi-ve-tenfizi',
		'litvanya-cumhuriyeti-mahkeme-kararlarinin-taninmasi-ve-tenfizi',
		'makedonya-cumhuriyeti-mahkeme-kararlarinin-taninmasi-ve-tenfizi',
		'mogolistan-mahkeme-kararlarinin-taninmasi-ve-tenfizi',
		'moldova-mahkeme-kararlarinin-taninmasi-ve-tenfizi',
		'iran-mahkeme-kararlarinin-taninmasi-ve-tenfizi',
		'irak-mahkeme-kararlarinin-taninmasi-ve-tenfizi',
		'hirvatistan-mahkeme-kararlarinin-taninmasi-ve-tenfizi',
		'gurcistan-mahkeme-kararlarinin-taninmasi-ve-tenfizi',
		'cezayir-mahkeme-kararlarin-taninmasi-ve-tenfizi',
		'bulgaristan-kararlarinin-taninmasi-ve-tenfizi',
		'bosna-hersek-mahkeme-kararlarinin-taninmasi-ve-tenfizi',
		'belarus-mahkeme-kararlarinin-taninmasi-ve-tenfizi',
		'arnavutluk-kararlarinin-taninmasi-ve-tenfizi',
		'azerbaycan-kararlarinin-taninmasi-ve-tenfizi',
		'cin-kararlarinin-taninmasi-ve-tenfizi',
		'romanya-mahkeme-kararlarinin-taninmasi-ve-tenfizi',
	);

	$en_templates = array(
		'enforcement-of-a-foreign-poland-judgment-in-turkey',
		'enforcement-of-a-foreign-romania-judgment-in-turkey',
		'enforcement-of-a-foreign-iran-judgment-in-turkey',
		'enforcement-of-a-chinese-foreign-judgment-in-turkey',
		'enforcement-of-a-foreign-ukraine-judgements-in-turkey',
		'recognition-and-enforcement-of-albanian-court-decisions-in-turkey',
		'recognition-and-enforcement-of-bosnia-and-herzegovina-court-decisions-in-turkey',
		'recognition-and-enforcement-of-bulgarian-court-decisions',
		'recognition-and-enforcement-of-iraqi-court-decisions-in-turkey',
		'recognition-and-enforcement-of-uzbekistan-court-judgments-in-turkey-treaty-based-grounds-and-procedural-framework',
		'recognition-and-enforcement-of-polish-court-decisions-in-turkey',
		'recognition-of-russian-court-decisions-in-turkey',
		'enforcement-of-a-foreign-austria-judgments-in-turkey',
		'recognition-and-enforcement-of-german-court-judgments-in-turkey-the-principle-of-reciprocity-and-practical-guidelines',
	);

	$out = array();
	foreach ( $tr_templates as $slug ) {
		$out[ $slug ] = $tenfiz;
	}
	foreach ( $en_templates as $slug ) {
		$out[ $slug ] = $tenfiz_en;
	}

	return $out;
}

/**
 * Flatten catalog to path => page meta + key/lang.
 *
 * @return array<string, array<string, string>>
 */
function cindemir_svc_unslash_path( string $path ): string {
	if ( $path !== '/' && substr( $path, -1 ) === '/' ) {
		return substr( $path, 0, -1 );
	}
	return $path;
}

function cindemir_svc_pages_by_path(): array {
	$out = array();
	foreach ( cindemir_svc_catalog() as $key => $langs ) {
		foreach ( $langs as $lang => $page ) {
			$path         = cindemir_svc_unslash_path( $page['path'] );
			$page['key']  = $key;
			$page['lang'] = $lang;
			$out[ $path ] = $page;
			$out[ $page['path'] ] = $page;
		}
	}
	return $out;
}
