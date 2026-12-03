<?php
defined( 'ABSPATH' ) || exit;

function cindemir_svc_content_tr( string $key ): array {
	$map = array(
		'tazminat'   => 'cindemir_svc_tr_tazminat',
		'tenfiz'     => 'cindemir_svc_tr_tenfiz',
		'mohuk'      => 'cindemir_svc_tr_mohuk',
		'yabancilar' => 'cindemir_svc_tr_yabancilar',
		'sirket'     => 'cindemir_svc_tr_sirket',
		'kripto'     => 'cindemir_svc_tr_kripto',
		'ceza'       => 'cindemir_svc_tr_ceza',
	);
	return $map[ $key ]();
}

function cindemir_svc_tr_tazminat(): array {
	return array(
		'lead'     => 'İstanbul’da meydana gelen trafik, iş, otel ve turizm kazalarında zarar görenler ile yakınları, tedavi gideri, kazanç kaybı, destekten yoksun kalma ve manevi tazminat talep edebilir. Büromuz Maltepe’de, İstanbul Anadolu Adliyesi ve İstanbul Bölge Adliye Mahkemesine yakındır; yabancı uyruklu kazazedelerin dosyalarını da aynı çerçevede inceler.',
		'sections' => array(
			array(
				'h2'     => 'Hangi olaylar bu sayfanın konusudur',
				'blocks' => array(
					array(
						'p' => 'Bu açılış sayfası, <a href="/hizmetlerimiz/">hizmetlerimiz</a> özetinin tazminat bölümünü somut bir URL’ye bağlar. Amaç, “İstanbul trafik kazası tazminat avukatı”, iş kazası veya otel kazası aramalarında tek konulu bir hedef sayfa sunmaktır.',
					),
					array(
						'ul' => array(
							'<strong>Trafik kazaları:</strong> sürücü, yolcu, yaya; zorunlu mali sorumluluk sigortası, kasko ve Güvence Hesabı.',
							'<strong>İş kazaları:</strong> işveren sorumluluğu, SGK rücuu, uzuv kaybı ve sürekli iş göremezlik.',
							'<strong>Otel ve turizm kazaları:</strong> havuz, kaydırak, balkon, asansör, gıda zehirlenmesi; işletmeci ve sigortacı.',
							'<strong>Tıbbi uygulama hatası:</strong> tedavi ve malpraktis iddialarında uzman raporu ve zamanaşımı.',
							'<strong>Ölüm:</strong> destekten yoksun kalma ve yakınların manevi tazminatı.',
						),
					),
				),
			),
			array(
				'h2'     => 'Hukuki dayanak (kısa)',
				'blocks' => array(
					array(
						'p' => 'Bedensel zarar ve ölümde 6098 sayılı Türk Borçlar Kanunu m. 53–56 esas alınır. Trafikte 2918 sayılı Karayolları Trafik Kanunu m. 85 ve m. 97, zarar görenin sigortacıya doğrudan başvurmasını mümkün kılar. İş kazasında 6331 sayılı İş Sağlığı ve Güvenliği Kanunu ile 5510 sayılı Kanun birlikte okunur. Otel ve turizm işletmelerinde sözleşmesel özen yükümlülüğü ve haksız fiil yan yana durur.',
					),
					array(
						'p' => 'Yabancı uyruklu bir kazazede Türkiye’de yaralanmışsa, yargılama Türk mahkemelerinde yürür; yurt dışında süren tedavi belgelerinin tercümesi ve faturaların dosyaya bağlanması gerekir. Ayrıntı için <a href="/yabanci-uyruklu-trafik-kazasi-tazminat/">yabancı uyruklu trafik kazası tazminatı</a> yazısına bakılabilir.',
					),
				),
			),
			array(
				'h2'     => 'Dosyada ne incelenir',
				'blocks' => array(
					array(
						'ul' => array(
							'Olay tutanağı, kaza tespit tutanağı, kamera ve tanık beyanı.',
							'Kusur oranı ve gerektiğinde kusur tespiti davası.',
							'Sağlık kurulu, maluliyet ve aktüerya hesabı.',
							'Sigorta poliçesi limiti, rücu ve tahkim (Sigorta Tahkim Komisyonu) seçeneği.',
							'Yabancı belgelerde apostil veya konsolosluk onayı.',
						),
					),
					array(
						'note' => 'Tazminat miktarı genel bir tarife değildir. Gelir, yaş, kusur, bakmakla yükümlü olunan kişiler ve tedavi süreci somut dosyada hesaplanır. “Ne kadar tazminat alırım” sorusunun tek bir rakamı yoktur.',
					),
				),
			),
		),
		'related'  => array(
			array( 'href' => '/trafik-kazalari-ve-tazminat-miktari/', 'text' => 'Trafik kazaları ve tazminat miktarı' ),
			array( 'href' => '/olumlu-ve-yaralanmali-trafik-kazalarinda-tazminat/', 'text' => 'Ölümlü ve yaralanmalı trafik kazası tazminatı' ),
			array( 'href' => '/is-kazalarinda-maddi-ve-manevi-tazminat/', 'text' => 'İş kazalarında maddi ve manevi tazminat' ),
			array( 'href' => '/yabanci-uyruklu-trafik-kazasi-tazminat/', 'text' => 'Yabancı uyruklu trafik kazası tazminatı' ),
			array( 'href' => '/en/compensation-hotel-accidents-turkey/', 'text' => 'Hotel accident claims in Turkey (EN)' ),
		),
		'faq'      => array(
			array(
				'q' => 'Sigorta şirketine doğrudan dava açılabilir mi?',
				'a' => 'Karayolları Trafik Kanunu m. 97, zorunlu mali sorumluluk sigortasında zarar görenin sigortacıya doğrudan talepte bulunabileceğini ve dava açabileceğini düzenler. Limit aşımı ve işleten/sürücü sorumluluğu ayrıca değerlendirilir.',
			),
			array(
				'q' => 'Yurt dışında yaşayan yakınlar Türkiye’deki kaza için vekâlet verebilir mi?',
				'a' => 'Evet. Konsolosluk onaylı veya apostilli vekâletname ile dosya takip edilebilir. Tedavi yurt dışında sürüyorsa fatura ve raporların onaylı tercümesi gerekir.',
			),
		),
	);
}

function cindemir_svc_tr_tenfiz(): array {
	return array(
		'lead'     => 'Yabancı bir mahkeme veya hakem kararının Türkiye’de hüküm ve sonuç doğurması, kural olarak 5718 sayılı Milletlerarası Özel Hukuk ve Usul Hukuku Hakkında Kanun (MÖHUK) çerçevesinde tanıma veya tenfiz kararına bağlıdır. 2675 sayılı eski kanun yürürlükte değildir; güncel inceleme 5718’e göre yapılır.',
		'sections' => array(
			array(
				'h2'     => 'Tanıma ile tenfiz ayrımı',
				'blocks' => array(
					array(
						'p' => '<strong>Tanıma</strong>, yabancı ilâmın Türkiye’de kesin hüküm veya kesin delil etkisinin kabulüdür (MÖHUK m. 58). Nüfus tescili, boşanmanın Türkiye’de sonuç doğurması gibi icra edilmeyen sonuçlar bu yoldadır. <strong>Tenfiz</strong>, ilâmın Türkiye’de icra edilebilir hâle gelmesidir (m. 50–57). Nafaka, alacak, teslim gibi edimler tenfiz ister. Tanımada m. 54/1-a’daki mütekabiliyet şartı aranmaz.',
					),
					array(
						'p' => 'Hakem kararlarında 1958 New York Sözleşmesi ve MÖHUK’un tahkime ilişkin hükümleri birlikte okunur. ICSID kararları ayrı bir icra rejimine tabidir.',
					),
				),
			),
			array(
				'h2'     => 'MÖHUK m. 54 şartları',
				'blocks' => array(
					array(
						'ul' => array(
							'<strong>Mütekabiliyet:</strong> andlaşma, kanun hükmü veya fiilî uygulama (yalnız tenfiz).',
							'<strong>Münhasır yetki:</strong> ilâmın Türk mahkemelerinin münhasır yetkisine girmeyen bir konuda verilmiş olması.',
							'<strong>Kamu düzeni:</strong> hükmün Türk kamu düzenine açıkça aykırı olmaması.',
							'<strong>Savunma hakkı:</strong> davalının usulüne uygun çağrılmış ve temsil edilmiş olması; gıyapta karar tek başına engel değildir.',
						),
					),
					array(
						'p' => 'MÖHUK m. 53 uyarınca dilekçeye, yabancı ilâmın usulen onanmış aslı veya örneği, kesinleşme belgesi ve onaylı Türkçe tercümeleri eklenir. Fotokopi ile tenfiz istenemez.',
					),
				),
			),
			array(
				'h2'     => 'Görevli mahkeme ve ülke yazıları',
				'blocks' => array(
					array(
						'p' => 'Görevli mahkeme kural olarak asliye hukuk mahkemesidir (m. 51). Aile hukukuna ilişkin kararlarda aile mahkemesi görevlidir. Ülke ülke yazıların bir kısmı aynı şablonun ülke adı değiştirilmiş hâlidir; otorite bu açılış sayfasında ve güncellenmiş ülke incelemelerinde toplanmalıdır. Şablon metinler dizinlenmez.',
					),
					array(
						'p' => 'Andlaşma ve Yargıtay uygulamasıyla somutlaşmış dosyalar: <a href="/almanya-mahkeme-kararlarinin-taninmasi-ve-tenfizi/">Almanya</a>, <a href="/italyan-mahkeme-kararlarinin-turkiyede-taninmasi-ve-tenfizi-ikili-mukavelename-ve-yargitay-kararlari/">İtalya</a>, <a href="/rusya-federasyonu-kararlarinin-taninmasi-ve-tenfizi/">Rusya</a>, <a href="/avusturya-mahkeme-kararlarinin-tanima-ve-tenfizi/">Avusturya</a>, <a href="/kuzey-kibris-turk-cumhuriyeti-mahkeme-kararlarinin-taninmasi-ve-tenfizi/">KKTC</a>. Genel çerçeve için eski tarihli <a href="/yabanci-mahkeme-kararlarinin-turkiyede-taninmasi-ve-tenfizi/">sütun yazısı</a> hâlâ 2675’e atıf içerir; güncel yol bu sayfadır.',
					),
				),
			),
		),
		'related'  => array(
			array( 'href' => '/almanya-mahkeme-kararlarinin-taninmasi-ve-tenfizi/', 'text' => 'Almanya mahkeme kararlarının tanınması' ),
			array( 'href' => '/rusya-federasyonu-kararlarinin-taninmasi-ve-tenfizi/', 'text' => 'Rusya Federasyonu kararlarının tenfizi' ),
			array( 'href' => '/italyan-mahkeme-kararlarinin-turkiyede-taninmasi-ve-tenfizi-ikili-mukavelename-ve-yargitay-kararlari/', 'text' => 'İtalyan kararları: mukavelename ve Yargıtay' ),
			array( 'href' => '/uncitral-hakem-karari-turkiyede-tenfiz-yargitay-2026/', 'text' => 'UNCITRAL hakem kararının tenfizi (2026)' ),
			array( 'href' => '/milletlerarasi-ozel-hukuk/', 'text' => 'Milletlerarası özel hukuk' ),
		),
		'faq'      => array(
			array(
				'q' => 'Yabancı boşanma kararı Türkiye’de otomatik geçerli midir?',
				'a' => 'Hayır. Nüfusa işlenmesi veya kesin hüküm etkisi için kural olarak tanıma (bazen tenfiz) davası gerekir. Kararın niteliği ve ilgili devletle andlaşma ayrı incelenir.',
			),
			array(
				'q' => 'Hakem kararı ile mahkeme ilâmı aynı usulle mi tenfiz edilir?',
				'a' => 'Hayır. Mahkeme ilâmlarında MÖHUK m. 50 vd.; yabancı hakem kararlarında New York Sözleşmesi ve tahkim hükümleri uygulanır. ICSID ayrı rejimdir.',
			),
		),
	);
}

function cindemir_svc_tr_mohuk(): array {
	return array(
		'lead'     => 'Yabancılık unsuru taşıyan özel hukuk uyuşmazlıklarında yetkili mahkeme ve uygulanacak hukuk, 5718 sayılı MÖHUK ile varsa milletlerarası andlaşmalara göre belirlenir. Bu sayfa tenfizden ayrıdır: henüz yabancı bir ilâm yokken, davanın nerede ve hangi hukuka göre görüleceği konuşulur.',
		'sections' => array(
			array(
				'h2'     => 'Yetki ve uygulanacak hukuk',
				'blocks' => array(
					array(
						'p' => 'Sözleşmelerde hukuk seçimi ve yetki şartı, haksız fiilde zarar yeri, aile ve mirasta vatandaşlık veya mutad mesken, şirketlerde kuruluş hukuku sık karşılaşılan bağlama noktalarıdır. Türk mahkemelerinin münhasır yetkisi (örneğin Türkiye’deki taşınmazın aynına ilişkin davalar) hukuk seçimiyle aşılamaz.',
					),
					array(
						'p' => 'Uluslararası mal satımında 1980 CISG, tarafların işyerlerinin akit devletlerde bulunması ve çekince kurallarıyla devreye girer. Teslim, ayıp bildirimi ve bedel bu çerçevede incelenir.',
					),
				),
			),
			array(
				'h2'     => 'Tahkim ve sınır ötesi ticaret',
				'blocks' => array(
					array(
						'p' => 'Milletlerarası ticari tahkimde tahkim anlaşmasının geçerliliği, hakem heyeti, ihtiyati tedbir ve sonrasında <a href="/tanima-tenfiz/">tenfiz</a> ayrı aşamalardır. Büro taraf vekilliği ile hakemliği karıştırmaz.',
					),
					array(
						'p' => 'İngilizce özet için <a href="/en/private-international-law-rules/">private international law rules</a> ve haksız fiil bağlama kuralı yazısı <a href="/en/private-international-law-regarding-the-tort-in-turkey/">tort in Turkey</a> duruyor.',
					),
				),
			),
			array(
				'h2'     => 'Kamu düzeni, vasıflandırma, ispat',
				'blocks' => array(
					array(
						'p' => 'Yabancı hukukun uygulanması, Türk kamu düzenine açık aykırılıkta durur. Önce uyuşmazlığın Türk hukuku açısından nasıl vasıflandırıldığı (sözleşme, haksız fiil, şirket, aile) bakılır; bağlama kuralı ondan sonra seçilir. Yabancı hukukun içeriği iddia eden tarafa düşer; mahkeme gerekirse bilirkişi veya ilgili hukuk fakültesi görüşü ister.',
					),
					array(
						'p' => 'İhtiyati tedbir, delil tespiti ve Türkiye’deki malvarlığına tedbir, esasa uygulanacak hukuktan bağımsız olarak Türk usulüne göredir. Sınır ötesi tebligat 7201 sayılı Tebligat Kanunu ve ilgili andlaşmalarla yürür. Bu sayfa <a href="/tanima-tenfiz/">tanıma-tenfiz</a> ve <a href="/sirketler-hukuku/">alacak tahsili</a> ile birlikte okunmalıdır: yetki birinde, icra diğerindedir.',
					),
				),
			),
		),
		'related'  => array(
			array( 'href' => '/tanima-tenfiz/', 'text' => 'Tanıma ve tenfiz' ),
			array( 'href' => '/en/private-international-law-rules/', 'text' => 'Private international law rules (EN)' ),
			array( 'href' => '/en/private-international-law-regarding-the-tort-in-turkey/', 'text' => 'Tort connecting factors (EN)' ),
			array( 'href' => '/binance-international-ve-tahkim-klozu/', 'text' => 'Binance International ve tahkim klozu' ),
		),
		'faq'      => array(
			array(
				'q' => 'Sözleşmede “İngiliz hukuku uygulanır” yazması Türkiye’de davayı kapatır mı?',
				'a' => 'Hayır. Hukuk seçimi uygulanacak hukuku etkileyebilir; Türk mahkemesinin uluslararası yetkisi ve münhasır yetki kuralları ayrıca bakılır. Kamu düzeni de sınır çizer.',
			),
		),
	);
}

function cindemir_svc_tr_yabancilar(): array {
	return array(
		'lead'     => '6458 sayılı Yabancılar ve Uluslararası Koruma Kanunu, sınır dışı etme, giriş yasağı, ikamet ve uluslararası korumayı düzenler. Vatandaşlık reddi ve milletlerarası aile/miras işleri de aynı pratikte sık birikir. Süreler kısadır; tebligattan sonra idari yargı yolu kaçabilir.',
		'sections' => array(
			array(
				'h2'     => 'Sınır dışı ve giriş yasağı',
				'blocks' => array(
					array(
						'p' => 'Sınır dışı kararına karşı idare mahkemesinde iptal davası açılır. 6458 sayılı Kanun m. 53 uyarınca başvuru süresi tebliğden itibaren yedi gündür; yürütmenin durdurulması istenmezse işlem uygulanabilir. Geri göndermeme (non-refoulement) yasağı, hamilelik, ağır hastalık ve insan ticareti mağduriyeti ayrı değerlendirilir.',
					),
					array(
						'p' => 'Uygulama notları için <a href="/sinirdisi-kararinin-iptali/">sınırdışı kararının iptali</a> ve İngilizce <a href="/en/deportation-law-in-turkey/">deportation law in Turkey</a> yazıları duruyor.',
					),
				),
			),
			array(
				'h2'     => 'Vatandaşlık, koruma, aile ve miras',
				'blocks' => array(
					array(
						'ul' => array(
							'Vatandaşlık başvurusunun reddine karşı iptal (<a href="/turk-vatandasligi-basvurusu-reddi-ve-iptal-davasi/">red ve iptal davası</a>).',
							'Uluslararası koruma (mülteci, şartlı mülteci, ikincil koruma) ve imza yükümlülüğü.',
							'Yurt dışında kullanılacak adli sicil belgesi ve apostil.',
							'Yabancılık unsuru taşıyan boşanma, velayet, soybağı; yabancı boşanmanın Türkiye’de tanınması için <a href="/tanima-tenfiz/">tanıma</a>.',
							'Milletlerarası tereke: mirasçılığın belgelenmesi ve Türkiye’deki malvarlığı.',
						),
					),
					array(
						'p' => 'İkamet izni, vize ihlali ve çalışma izni olmadan çalışma, 6458 m. 54’teki sınır dışı sebeplerinin sık görülenleridir. “Türkiye’yi terke davet” (kendi imkânıyla çıkış) bazı dosyalarda giriş yasağını önler; kaçma riski, sahte belge ve kamu düzeni gerekçelerinde bu yol kapalıdır. İdari gözetim süresi ve geri gönderme merkezine sevk, iptal davasından ayrı itirazlara tabidir.',
					),
					array(
						'p' => 'Aile dosyasında yabancı mahkeme kararı varsa önce kararın niteliği (velayet, nafaka, boşanma) ayrılır; icrai sonuç tenfiz, sicil sonucu tanıma ister. Soybağı ve evlat edinmede kamu düzeni incelemesi daha sıkıdır. Adli sicil belgesi yurt dışında vize veya vatandaşlık için isteniyorsa apostil veya konsolosluk onayı dosyanın parçasıdır.',
					),
				),
			),
		),
		'related'  => array(
			array( 'href' => '/sinirdisi-kararinin-iptali/', 'text' => 'Sınırdışı kararının iptali' ),
			array( 'href' => '/turk-vatandasligi-basvurusu-reddi-ve-iptal-davasi/', 'text' => 'Vatandaşlık reddi ve iptal davası' ),
			array( 'href' => '/en/foreigners-and-international-protection-in-turkey/', 'text' => 'Foreigners and international protection (EN)' ),
			array( 'href' => '/en/foreigners-prohibited-from-entry-to-turkey/', 'text' => 'Entry bans (EN)' ),
			array( 'href' => '/soybagi-ile-turk-vatandasligini-kazanmak-icin-gerekli-belgeler/', 'text' => 'Soybağı ile vatandaşlık belgeleri' ),
		),
		'faq'      => array(
			array(
				'q' => 'Sınır dışı kararına itiraz süresi nedir?',
				'a' => '6458 sayılı Kanun m. 53: tebliğden itibaren yedi gün içinde idare mahkemesine başvurulur. Süre kaçarsa karar kesinleşir; idari gözetim için sulh ceza hâkimliği ayrı bir yoldur.',
			),
			array(
				'q' => 'Avukat sınır dışı kararını durdurabilir mi?',
				'a' => 'Mahkeme yürütmeyi durdurma kararı verirse işlem durur. Dava dilekçesinde bu talep ve geri göndermeme gerekçeleri somut belgelerle yazılmalıdır.',
			),
		),
	);
}

function cindemir_svc_tr_sirket(): array {
	return array(
		'lead'     => 'Yabancı ve yerli müvekkiller için Türkiye’de şirket kuruluşu, pay devri, ticari sözleşme ve alacak tahsili aynı pratikte yürür. Alacakta ihtarname, arabuluculuk, dava ve icra ayrı basamaklardır; yabancı ilâma dayanan tahsilde önce <a href="/tanima-tenfiz/">tenfiz</a> gerekir.',
		'sections' => array(
			array(
				'h2'     => 'Kuruluş, pay ve sözleşme',
				'blocks' => array(
					array(
						'p' => 'Anonim ve limited şirket kuruluşu 6102 sayılı Türk Ticaret Kanunu’na göredir. Yabancı müdürlerde çalışma izni, irtibat bürosu (ticari faaliyet yasağı) ve serbest bölge ayrı rejimlerdir. Esas sözleşme, imza sirküleri ve pay devri defter kayıtlarıyla birlikte incelenir.',
					),
					array(
						'ul' => array(
							'<a href="/anonim-sirket-kurmak-turk-ticaret-kanunu-kapsaminda-sirket-kurma-ve-esas-sozlesme-duzenleme-rehberi-2/">Anonim şirket kuruluş rehberi</a>',
							'<a href="/yabanci-irtibat-burosu-kurulusu/">Yabancı irtibat bürosu kuruluşu</a>',
							'<a href="/en/liaison-office-establishment-in-turkey/">Liaison office rules (EN)</a>',
							'<a href="/yabanci-sirket-muduru-calisma-izni-sorunu-ve-cozumu/">Yabancı şirket müdürü çalışma izni</a>',
						),
					),
				),
			),
			array(
				'h2'     => 'Ticari alacak ve icra',
				'blocks' => array(
					array(
						'p' => 'Satış bedeli, distribütör ve hizmet alacaklarında sözleşme, fatura, teslim ve yazışma birlikte okunur. İcra ve İflas Kanunu’ndaki ilâmlı / ilâmsız takip ayrımı, itirazın iptali ve ihtiyati haciz dosyanın niteliğine göre seçilir. Yabancı şirketlerin Türkiye’deki borçlularına karşı takip, tebligat ve yetki kuralları MÖHUK ile kesişir.',
					),
					array(
						'p' => 'İngilizce pratik notlar: <a href="/en/debt-recovery-in-turkey/">debt recovery</a>, <a href="/en/who-can-collect-debt-in-turkey/">who can collect debt</a>, <a href="/en/methods-of-debt-collection-in-the-light-of-turkish-law/">methods of debt collection</a>.',
					),
					array(
						'p' => 'Ticari davalarda dava şartı arabuluculuk çoğu alacak için zorunludur; atlanırsa dava usulden reddedilir. İcra dairesi yetkisi, borçlunun yerleşim yeri veya malvarlığının bulunduğu yerdir. Yabancı alacaklıda tebligat ve yabancılık teminatı (MÖHUK m. 48) ayrıca bakılır; andlaşma varsa teminattan muafiyet ileri sürülebilir. Gayrimenkul alımında tapu kaydı, ipotek, şerh ve yabancıların taşınmaz edinme sınırları kuruluş dosyasından ayrı bir incelemedir.',
					),
				),
			),
		),
		'related'  => array(
			array( 'href' => '/anonim-sirket-kurmak-turk-ticaret-kanunu-kapsaminda-sirket-kurma-ve-esas-sozlesme-duzenleme-rehberi-2/', 'text' => 'Anonim şirket kuruluş rehberi' ),
			array( 'href' => '/yabanci-irtibat-burosu-kurulusu/', 'text' => 'İrtibat bürosu kuruluşu' ),
			array( 'href' => '/en/company-establishment-in-turkey-no-pre-permits/', 'text' => 'Company establishment, no pre-permits (EN)' ),
			array( 'href' => '/en/debt-recovery-in-turkey/', 'text' => 'Debt recovery in Turkey (EN)' ),
			array( 'href' => '/kripto-varliklar/', 'text' => 'Kripto varlıklar' ),
		),
		'faq'      => array(
			array(
				'q' => 'Yabancı mahkeme ilâmıyla doğrudan icra başlatılabilir mi?',
				'a' => 'Kural olarak hayır. Önce tenfiz kararı alınır; sonra ilâmlı icra yürür. İstisnalar andlaşma ve hakem kararı rejimine göre ayrıca bakılır.',
			),
		),
	);
}

function cindemir_svc_tr_kripto(): array {
	return array(
		'lead'     => 'Türkiye’de kripto varlık hizmet sağlayıcıları 7518 sayılı Kanun ile 6362 sayılı Sermaye Piyasası Kanunu’na eklenen hükümlere tabidir. Platform, saklama, tanıtım ve dolandırıcılık dosyaları hem özel hukuk hem ceza hukuku doğurabilir.',
		'sections' => array(
			array(
				'h2'     => 'Düzenleme çerçevesi',
				'blocks' => array(
					array(
						'p' => '7518, kripto varlık hizmet sağlayıcılarının SPK izni, müşteri varlıklarının saklanması ve tanıtım kurallarını getirir. MASAK yükümlülükleri ve 5549 sayılı Kanun ayrı durur. AB MiCA ile 7518 birebir aynı rejim değildir; karşılaştırmalı yazılar bu ayrımı işler.',
					),
					array(
						'p' => 'Varlığın niteliği (menkul kıymet, e-para, fayda token’ı) uygulanacak hükmü değiştirir. Bu sınıflandırma olmadan “kripto davası” tek bir kalıp değildir.',
					),
				),
			),
			array(
				'h2'     => 'Uyuşmazlık ve suç isnadı',
				'blocks' => array(
					array(
						'ul' => array(
							'Platformun çekim, saklama veya emir hatasından doğan alacak.',
							'P2P ve “pig butchering” dolandırıcılığında mağdur yolları.',
							'Influencer tanıtımında SPK ve tüketici hukuku.',
							'Ceza soruşturması için <a href="/ceza-hukuku/">yabancılık unsuru ceza</a> sayfası.',
						),
					),
					array(
						'p' => '7518 sonrası platform sözleşmelerindeki tahkim şartı, tüketicinin Türkiye’deki yerleşimi ve SPK’nın idari tedbirleri yan yana durur. Transferin zincir üzerinde izlenmesi delil olur; özel anahtarın kaybı tek başına karşı tarafın borcunu doğurmaz. Saklama hesabının müşteri adına ayrılmaması hem düzenleyici yaptırım hem tazminat konusu olabilir. Yurt dışı borsaya karşı yetki, <a href="/milletlerarasi-ozel-hukuk/">MÖHUK</a> bağlama kuralları ve tahkim şartının geçerliliği ile çözülür.',
					),
				),
			),
		),
		'related'  => array(
			array( 'href' => '/sermaye-piyasasi-kanununda-kripto-varlik-duzenlemesi/', 'text' => 'SPK’da kripto varlık düzenlemesi' ),
			array( 'href' => '/kripto-varlik-hukuku-mica-ve-7518-sayili-kanunun-karsilastirilmasi/', 'text' => 'MiCA ve 7518 karşılaştırması' ),
			array( 'href' => '/kripto-varlik-dolandiriciligi-yaygin-yontemler-hukuki-degerlendirme-ve-magdurlar-icin-yol-haritasi/', 'text' => 'Kripto dolandırıcılığı yol haritası' ),
			array( 'href' => '/en/turkey-crypto-crimes-legal-framework-common-offenses-and-enforcement-trends/', 'text' => 'Crypto crimes framework (EN)' ),
			array( 'href' => '/avrupa-birligi-kripto-varlik-piyasalari-tuzugu/', 'text' => 'AB kripto varlık piyasaları tüzüğü' ),
		),
		'faq'      => array(
			array(
				'q' => 'Kayıp USDT için Türkiye’de dava açılır mı?',
				'a' => 'Yetki, uygulanacak hukuk, platformun sözleşmesindeki tahkim şartı ve failin Türkiye ile bağlantısı somut bakılır. MASAK bildirimi ve ceza şikâyeti özel hukuk davasının yerini tutmaz.',
			),
		),
	);
}

function cindemir_svc_tr_ceza(): array {
	return array(
		'lead'     => 'Yabancılık unsuru taşıyan ceza dosyalarında müdafilik, havalimanı ve gümrük soruşturmaları, uluslararası uyuşturucu ticareti iddiaları, Interpol/iade ve adli yardımlaşma bir arada durur. Büro, şüpheli/sanık müdafiliği ile suçtan zarar gören vekilliğini aynı dosyada birleştirmez.',
		'sections' => array(
			array(
				'h2'     => 'Sınır, gözaltı ve müdafilik',
				'blocks' => array(
					array(
						'p' => 'Havalimanı, liman, gümrük ve kara sınırındaki elkoyma ve ifade işlemlerinde müdafi talebi geciktirilemez. Gözaltı, tutuklama, tutukluluğun incelenmesi ve adli kontrol 5271 sayılı CMK’ya göredir. Yabancı sanığa çevirmen ve konsolosluk bildirimi usul güvencesidir.',
					),
					array(
						'p' => 'Tutuklu ve hükümlüyle cezaevinde avukat görüşmesi, iade dosyasında ise 6706 sayılı Cezai Konularda Uluslararası Adli İş Birliği Kanunu ve ilgili andlaşmalar incelenir.',
					),
				),
			),
			array(
				'h2'     => 'Sık görülen isnatlar',
				'blocks' => array(
					array(
						'ul' => array(
							'Uyuşturucu ticareti ve transit geçiş iddiaları.',
							'Uluslararası ticaret, fatura ve gümrükle bağlantılı suçlar.',
							'Kripto varlık, bilişim ve çevrimiçi dolandırıcılık; ayrıntı <a href="/kripto-varliklar/">kripto</a> sayfasında.',
							'Interpol kırmızı bülten ve iade: siyasi suç istisnası ve somut delil.',
						),
					),
					array(
						'p' => 'Ceza kaydı silme ve adli sicil belgesi yabancılar pratiğiyle kesişir: <a href="/en/criminal-record-deletion-in-turkey-for-foreign-nationals/">criminal record deletion</a>, <a href="/en/transfer-of-criminal-proceedings-under-turkish-law/">transfer of proceedings</a>.',
					),
					array(
						'p' => 'İade dosyasında çift cezalandırılabilirlik, siyasi suç istisnası, işkence yasağı ve somut delil eşiği 6706 sayılı Kanun ve ilgili andlaşmayla birlikte okunur. Kırmızı bülten yakalama kararı değildir; serbest bırakma, adli kontrol veya iade tutuklaması ayrı kararlardır. Aynı olayın Türkiye’de de soruşturulması halinde yetki ve ne bis in idem tartışılır. Sınır dışı kararı ceza dosyasından bağımsız idari işlemdir; ikisi aynı haftada gelebilir ve <a href="/yabancilar-hukuku/">yabancılar</a> süresi kaçmamalıdır.',
					),
				),
			),
		),
		'related'  => array(
			array( 'href' => '/en/turkey-crypto-crimes-legal-framework-common-offenses-and-enforcement-trends/', 'text' => 'Crypto crimes in Turkey (EN)' ),
			array( 'href' => '/en/transfer-of-criminal-proceedings-under-turkish-law/', 'text' => 'Transfer of criminal proceedings (EN)' ),
			array( 'href' => '/en/criminal-record-deletion-in-turkey-for-foreign-nationals/', 'text' => 'Criminal record deletion for foreigners (EN)' ),
			array( 'href' => '/yabancilar-hukuku/', 'text' => 'Yabancılar hukuku ve sınır dışı' ),
		),
		'faq'      => array(
			array(
				'q' => 'Interpol kaydı olan yabancı Türkiye’ye girebilir mi?',
				'a' => 'Giriş, iade ve yakalama ayrı işlemlerdir. Kırmızı bülten tek başına mahkûmiyet değildir; somut dosya, andlaşma ve siyasi suç istisnası incelenir. Genel bir “giremez” kuralı yoktur.',
			),
			array(
				'q' => 'Havalimanında ifade verirken avukat şart mı?',
				'a' => 'Şüpheli sıfatıyla ifade ve sorgu CMK güvencelerine tabidir. Müdafi hakkı vardır; vazgeçme usule uygun belgelenmelidir. Çevirmen sağlanmadan alınan ifade ayrıca tartışılır.',
			),
		),
	);
}
