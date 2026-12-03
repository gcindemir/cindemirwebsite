<?php
defined( 'ABSPATH' ) || exit;

function cindemir_svc_content_en( string $key ): array {
	$map = array(
		'tazminat'   => 'cindemir_svc_en_tazminat',
		'tenfiz'     => 'cindemir_svc_en_tenfiz',
		'mohuk'      => 'cindemir_svc_en_mohuk',
		'yabancilar' => 'cindemir_svc_en_yabancilar',
		'sirket'     => 'cindemir_svc_en_sirket',
		'kripto'     => 'cindemir_svc_en_kripto',
		'ceza'       => 'cindemir_svc_en_ceza',
	);
	return $map[ $key ]();
}

function cindemir_svc_en_tazminat(): array {
	return array(
		'lead'     => 'This page is the English landing for personal-injury work in Istanbul: traffic, workplace, hotel and tourism accidents, including fatal cases. The office is in Maltepe, near the Istanbul Anadolu Courthouse and the Regional Court of Appeal. Foreign visitors injured in Türkiye can instruct the firm by power of attorney.',
		'sections' => array(
			array(
				'h2'     => 'What this URL is for',
				'blocks' => array(
					array(
						'p' => 'Search demand for “Istanbul traffic accident lawyer” and hotel-accident claims needs a single-topic URL. The <a href="/en/services/">services</a> hub stays the overview; this page is the compensation target. Turkish text lives at <a href="/tazminat-hukuku/">/tazminat-hukuku/</a>.',
					),
					array(
						'ul' => array(
							'Road traffic: driver, passenger, pedestrian; compulsory motor liability, casco, Guarantee Fund.',
							'Workplace accidents and loss of earning capacity.',
							'Hotels: pool, slide, balcony, elevator, food poisoning.',
							'Medical malpractice where treatment in Türkiye is in issue.',
							'Fatal cases: loss of support and non-pecuniary claims of relatives.',
						),
					),
				),
			),
			array(
				'h2'     => 'Legal frame in brief',
				'blocks' => array(
					array(
						'p' => 'Bodily harm and death are assessed under the Turkish Code of Obligations (Law No. 6098) arts. 53–56. Traffic claims also use Highway Traffic Law No. 2918, including a direct action against the liability insurer (art. 97). Workplace files read Occupational Health and Safety Law No. 6331 with the social-security statute. Hotel operators owe a duty of care in contract and in tort.',
					),
					array(
						'note' => 'There is no tariff that tells you “how much compensation”. Income, age, fault, dependants and treatment abroad are calculated on the file. Medical records issued outside Türkiye need a sworn translation and, where required, an apostille.',
					),
				),
			),
		),
		'related'  => array(
			array( 'href' => '/en/compensation-hotel-accidents-turkey/', 'text' => 'Hotel accident compensation in Turkey' ),
			array( 'href' => '/en/hotel-accident-claims-in-turkey/', 'text' => 'Hotel accident claims' ),
			array( 'href' => '/en/insurance-arbitration-and-compensation-claims-regarding-road-accidents-in-turkey/', 'text' => 'Insurance arbitration in road accidents' ),
			array( 'href' => '/en/compensation-claims-for-medical-malpractice-in-turkey/', 'text' => 'Medical malpractice claims' ),
			array( 'href' => '/yabanci-uyruklu-trafik-kazasi-tazminat/', 'text' => 'Claims by foreign nationals (TR)' ),
		),
		'faq'      => array(
			array(
				'q' => 'Can a tourist sue after a hotel accident in Antalya or Istanbul?',
				'a' => 'Yes, if the accident and the operator have a sufficient link with Türkiye. Limitation periods run; evidence (incident report, medical notes, CCTV) should be preserved early. A consular power of attorney is usually enough to start.',
			),
			array(
				'q' => 'Do I claim against the driver or the insurer?',
				'a' => 'Often both. Art. 97 of Law No. 2918 allows a direct claim against the compulsory motor insurer within the policy limit. The operator and driver remain liable above the limit and for uninsured heads of damage.',
			),
		),
	);
}

function cindemir_svc_en_tenfiz(): array {
	return array(
		'lead'     => 'A foreign court judgment or arbitral award does not, by itself, operate as a Turkish writ of execution. Recognition and enforcement are governed by Law No. 5718 on Private International and Procedural Law (MÖHUK). The repealed Law No. 2675 is not the current statute.',
		'sections' => array(
			array(
				'h2'     => 'Recognition versus enforcement',
				'blocks' => array(
					array(
						'p' => '<strong>Recognition</strong> (art. 58) gives the foreign judgment res judicata or conclusive-evidence effect — typical for a divorce that must be recorded in the civil registry. <strong>Enforcement</strong> (arts. 50–57) makes a money or performance order executable in Türkiye. Reciprocity (art. 54/1-a) is required for enforcement, not for recognition.',
					),
					array(
						'p' => 'Arbitral awards follow the 1958 New York Convention together with the arbitration provisions of Turkish law. ICSID awards have a separate enforcement path.',
					),
				),
			),
			array(
				'h2'     => 'Article 54 conditions',
				'blocks' => array(
					array(
						'ul' => array(
							'Reciprocity by treaty, statute or de facto practice (enforcement only).',
							'The matter is not within the exclusive jurisdiction of Turkish courts.',
							'No manifest conflict with Turkish public policy.',
							'The defendant was duly summoned and able to defend; a default judgment is not automatically fatal.',
						),
					),
					array(
						'p' => 'Art. 53 requires a duly legalised original or certified copy of the judgment, proof that it is final, and sworn Turkish translations. A photocopy is not enough. Family judgments go to the family court; other judgments to the civil court of first instance (art. 51).',
					),
				),
			),
			array(
				'h2'     => 'Country notes',
				'blocks' => array(
					array(
						'p' => 'A set of older country posts repeats the same template with the state name swapped. Those URLs are noindexed and canonicalised here so they stop splitting authority. Substantive country notes that stay indexed include Germany, Italy, Russia, Austria and Northern Cyprus. The 2019 pillar post still cites Law 2675; use this page as the current outline.',
					),
				),
			),
		),
		'related'  => array(
			array( 'href' => '/en/enforcement-of-a-foreign-decision-in-turkey/', 'text' => 'Enforcement of a foreign decision in Turkey' ),
			array( 'href' => '/en/recognition-and-enforcement-of-german-judgments-in-turkey-reciprocity-and-court-of-cassation-case-law/', 'text' => 'German judgments: reciprocity and case law' ),
			array( 'href' => '/en/recognition-and-enforcement-of-italian-judgments-in-turkey-treaty-reciprocity-and-court-of-cassation-case-law/', 'text' => 'Italian judgments and the bilateral treaty' ),
			array( 'href' => '/en/recognition-and-enforcement-of-russian-federation-decisions-in-turkey/', 'text' => 'Russian Federation decisions' ),
			array( 'href' => '/en/enforcement-uncitral-arbitration-award-turkey-supreme-court-2026/', 'text' => 'UNCITRAL award enforcement, 2026' ),
		),
		'faq'      => array(
			array(
				'q' => 'Is a foreign divorce valid in Türkiye without a court case?',
				'a' => 'As a rule, no. Recognition (sometimes enforcement) is needed before the civil registry will record it. Treaties and the type of decree are checked file by file.',
			),
			array(
				'q' => 'Can I enforce an arbitral award and a court judgment the same way?',
				'a' => 'No. Court judgments use MÖHUK arts. 50 et seq. Foreign arbitral awards use the New York Convention. ICSID is again different.',
			),
		),
	);
}

function cindemir_svc_en_mohuk(): array {
	return array(
		'lead'     => 'Before there is a foreign judgment to enforce, a cross-border dispute still needs a forum and an applicable law. Law No. 5718 (MÖHUK) and any relevant treaty answer those questions. This page is not a substitute for <a href="/en/recognition-enforcement/">recognition and enforcement</a>.',
		'sections' => array(
			array(
				'h2'     => 'Jurisdiction and choice of law',
				'blocks' => array(
					array(
						'p' => 'Typical connecting factors: choice-of-law and forum clauses in contracts; place of the tort; nationality or habitual residence in family and succession; place of incorporation for companies. Exclusive jurisdiction over Turkish immovable property cannot be contracted away.',
					),
					array(
						'p' => 'The 1980 CISG may apply to international sales where the parties have their places of business in contracting states, subject to reservations. Delivery, conformity and notice of defects are then read under the Convention.',
					),
				),
			),
			array(
				'h2'     => 'Arbitration',
				'blocks' => array(
					array(
						'p' => 'Validity of the arbitration agreement, constitution of the tribunal, interim measures and later enforcement are separate steps. Counsel work and sitting as arbitrator are not combined on the same matter.',
					),
					array(
						'p' => 'Characterisation (contract, tort, company, family) is done under Turkish law before a connecting factor is applied. Foreign law is proved by the party that relies on it; the court may appoint an expert. Interim attachment of assets in Türkiye follows Turkish procedure even if the merits will be decided abroad. Service of documents uses the Notification Law and any applicable treaty. Read this page with <a href="/en/recognition-enforcement/">enforcement</a> and <a href="/en/company-debt-collection/">debt collection</a>: forum is one question, execution is another.',
					),
				),
			),
		),
		'related'  => array(
			array( 'href' => '/en/private-international-law-rules/', 'text' => 'Private international law rules' ),
			array( 'href' => '/en/private-international-law-regarding-the-tort-in-turkey/', 'text' => 'Tort connecting factors in Turkey' ),
			array( 'href' => '/en/recognition-enforcement/', 'text' => 'Recognition and enforcement' ),
			array( 'href' => '/en/enforcement-and-recognition-of-arbitral-awards-in-turkey/', 'text' => 'Arbitral awards in Turkey' ),
		),
		'faq'      => array(
			array(
				'q' => 'Does an English-law clause keep the case out of Turkish courts?',
				'a' => 'Not by itself. It may select the applicable law. International jurisdiction of Turkish courts and exclusive-jurisdiction rules are a different inquiry. Public policy can still intervene.',
			),
		),
	);
}

function cindemir_svc_en_yabancilar(): array {
	return array(
		'lead'     => 'Law No. 6458 on Foreigners and International Protection governs removal, entry bans, residence and asylum-related statuses. Citizenship refusals and cross-border family or estate files often sit in the same practice. Deadlines are short.',
		'sections' => array(
			array(
				'h2'     => 'Deportation and entry bans',
				'blocks' => array(
					array(
						'p' => 'An administrative-court action against a removal decision must be filed within seven days of notification (Law No. 6458 art. 53). Without a stay, the decision can be carried out. Non-refoulement, serious illness, pregnancy and trafficking victims are assessed separately from the removal grounds in art. 54.',
					),
					array(
						'p' => 'See also <a href="/en/deportation-law-in-turkey/">deportation law in Turkey</a> and <a href="/en/foreigners-prohibited-from-entry-to-turkey/">entry bans</a>. The Turkish twin of this landing is <a href="/yabancilar-hukuku/">/yabancilar-hukuku/</a>.',
					),
				),
			),
			array(
				'h2'     => 'Protection, citizenship, family',
				'blocks' => array(
					array(
						'ul' => array(
							'Refugee, conditional refugee and subsidiary protection; reporting (signature) duties.',
							'Annulment of a refused citizenship application.',
							'Criminal-record certificates and apostille for use abroad.',
							'Divorce, custody and parentage with a foreign element; recognition of a foreign divorce is a <a href="/en/recognition-enforcement/">recognition</a> file.',
						),
					),
					array(
						'p' => 'Overstay, working without a permit and a lapsed residence card are common art. 54 grounds. A voluntary-departure invitation can avoid an entry ban in some files; it is closed where there is a flight risk, forged documents or a public-order ground. Administrative detention in a removal centre is challenged on a different track from the annulment action. If a foreign family judgment exists, split the outcome: registry effect needs recognition, money or handover needs enforcement. Public-policy review is stricter in parentage and adoption.',
					),
				),
			),
		),
		'related'  => array(
			array( 'href' => '/en/foreigners-and-international-protection-in-turkey/', 'text' => 'Foreigners and international protection' ),
			array( 'href' => '/en/deportation-law-in-turkey/', 'text' => 'Deportation law in Turkey' ),
			array( 'href' => '/en/foreigners-prohibited-from-entry-to-turkey/', 'text' => 'Foreigners prohibited from entry' ),
			array( 'href' => '/en/criminal-record-certificate-in-turkey-how-to-obtain-and-legalize-a-turkish-police-clearance-certificate/', 'text' => 'Criminal record certificate and legalisation' ),
			array( 'href' => '/sinirdisi-kararinin-iptali/', 'text' => 'İptal of a deportation decision (TR)' ),
		),
		'faq'      => array(
			array(
				'q' => 'How many days do I have to challenge a deportation order?',
				'a' => 'Seven days from notification under art. 53 of Law No. 6458. Missing the period usually makes the decision final. Detention in a removal centre is challenged before the criminal peace judgeship, which is a different track.',
			),
		),
	);
}

function cindemir_svc_en_sirket(): array {
	return array(
		'lead'     => 'Company formation, share transfers, commercial contracts and debt recovery in Türkiye sit on this URL. A foreign judgment used as a collection title still needs <a href="/en/recognition-enforcement/">enforcement</a> before Turkish execution offices will act on it.',
		'sections' => array(
			array(
				'h2'     => 'Formation and governance',
				'blocks' => array(
					array(
						'p' => 'Joint-stock and limited companies follow the Turkish Commercial Code (Law No. 6102). Foreign directors may need a work permit. A liaison office may not trade. Articles of association, signature circulars and the share ledger have to match the intended transfer.',
					),
				),
			),
			array(
				'h2'     => 'Collecting a commercial debt',
				'blocks' => array(
					array(
						'p' => 'Unpaid invoices, distribution and service contracts are read with delivery evidence and correspondence. Turkish enforcement law distinguishes titled and untitled proceedings, objections and precautionary attachment. Service of documents on a Turkish debtor and international jurisdiction intersect with MÖHUK. Mandatory mediation applies to most commercial claims; skipping it gets the lawsuit dismissed. A foreign claimant may have to give a security for costs (MÖHUK art. 48) unless a treaty waives it. Real-estate purchases — title, mortgage, annotations and foreign-ownership limits — are a separate review from company formation.',
					),
				),
			),
		),
		'related'  => array(
			array( 'href' => '/en/company-establishment-in-turkey-no-pre-permits/', 'text' => 'Company establishment without pre-permits' ),
			array( 'href' => '/en/debt-recovery-in-turkey/', 'text' => 'Debt recovery in Turkey' ),
			array( 'href' => '/en/who-can-collect-debt-in-turkey/', 'text' => 'Who can collect debt in Turkey' ),
			array( 'href' => '/en/methods-of-debt-collection-in-the-light-of-turkish-law/', 'text' => 'Methods of debt collection' ),
			array( 'href' => '/en/liaison-office-establishment-in-turkey/', 'text' => 'Liaison office establishment' ),
		),
		'faq'      => array(
			array(
				'q' => 'Can I start execution on a foreign court judgment tomorrow?',
				'a' => 'Not as a rule. Obtain an enforcement (tenfiz) order first, then file titled execution. Arbitration awards follow the New York Convention path instead.',
			),
		),
	);
}

function cindemir_svc_en_kripto(): array {
	return array(
		'lead'     => 'Crypto-asset service providers in Türkiye are addressed by Law No. 7518, which amended Capital Markets Law No. 6362. Platform, custody, promotion and fraud disputes can be civil, regulatory and criminal at once.',
		'sections' => array(
			array(
				'h2'     => 'Regulatory outline',
				'blocks' => array(
					array(
						'p' => 'Law 7518 introduced licensing of crypto-asset service providers, custody of client assets and promotion rules under the Capital Markets Board (SPK). AML duties under MASAK remain separate. EU MiCA is a useful comparison, not a copy of the Turkish statute. Whether the token is a security, e-money or a utility token changes the analysis.',
					),
				),
			),
			array(
				'h2'     => 'Disputes',
				'blocks' => array(
					array(
						'ul' => array(
							'Failed withdrawals, custody gaps and order errors on an exchange.',
							'P2P and pig-butchering fraud; criminal complaint versus civil recovery.',
							'Influencer promotions and consumer-law overlay.',
							'Investigations with a foreign element: <a href="/en/criminal-law/">criminal-law landing</a>.',
						),
					),
					array(
						'p' => 'After Law 7518, an exchange’s arbitration clause, the consumer’s residence in Türkiye and SPK administrative measures sit side by side. On-chain tracing is evidence; losing a private key does not by itself create a claim against a counterparty. Client assets that were not segregated can be both a regulatory breach and a damages claim. Jurisdiction over an offshore venue is a <a href="/en/private-international-law/">private-international-law</a> question.',
					),
				),
			),
		),
		'related'  => array(
			array( 'href' => '/en/crypto-asset-regulation-under-the-turkish-capital-markets-law/', 'text' => 'Crypto-assets under the Capital Markets Law' ),
			array( 'href' => '/en/crypto-asset-law-a-comparison-of-mica-and-turkish-law-no-7518/', 'text' => 'MiCA compared with Law 7518' ),
			array( 'href' => '/en/crypto-asset-fraud-common-schemes-legal-evaluation-and-victims-legal-remedies/', 'text' => 'Crypto fraud schemes and remedies' ),
			array( 'href' => '/en/turkey-crypto-crimes-legal-framework-common-offenses-and-enforcement-trends/', 'text' => 'Crypto crimes: offences and trends' ),
			array( 'href' => '/en/a-practical-overview-of-crypto-asset-service-providers-and-platforms-in-turkiye/', 'text' => 'CASP and platform overview' ),
		),
		'faq'      => array(
			array(
				'q' => 'Can I sue in Türkiye for USDT sent to an offshore platform?',
				'a' => 'Jurisdiction, applicable law, the platform’s arbitration clause and any Turkish connecting factor have to be mapped first. An AML report or a criminal complaint does not replace a civil claim, and the reverse is also true.',
			),
		),
	);
}

function cindemir_svc_en_ceza(): array {
	return array(
		'lead'     => 'Criminal files with a foreign element include airport and border investigations, international drug-trafficking allegations, Interpol/extradition and mutual legal assistance. The firm does not act for the suspect and the injured party on the same file.',
		'sections' => array(
			array(
				'h2'     => 'Custody and defence',
				'blocks' => array(
					array(
						'p' => 'At airports, ports, customs and land borders, the right to counsel should not be delayed. Custody, detention review and judicial control follow the Criminal Procedure Code (Law No. 5271). A foreign suspect is entitled to an interpreter and consular notice. Prison visits and extradition files are read with Law No. 6706 on international judicial cooperation in criminal matters.',
					),
				),
			),
			array(
				'h2'     => 'Typical allegations',
				'blocks' => array(
					array(
						'ul' => array(
							'Drug trafficking and transit cases.',
							'Customs, invoicing and cross-border trade offences.',
							'Crypto-asset and cyber-enabled fraud; see <a href="/en/crypto-assets/">crypto-assets</a>.',
							'Interpol Red Notices and extradition, including the political-offence exception.',
						),
					),
					array(
						'p' => 'Extradition files read dual criminality, the political-offence exception and the prohibition of torture together with Law No. 6706 and the relevant treaty. A Red Notice is not an arrest warrant of a Turkish court. Release, judicial control or extradition detention are separate orders. If Türkiye is also investigating the same facts, jurisdiction and ne bis in idem arise. A removal decision is an administrative act independent of the criminal file; the seven-day <a href="/en/immigration-deportation/">deportation</a> clock can run in the same week.',
					),
				),
			),
		),
		'related'  => array(
			array( 'href' => '/en/turkey-crypto-crimes-legal-framework-common-offenses-and-enforcement-trends/', 'text' => 'Crypto crimes in Turkey' ),
			array( 'href' => '/en/transfer-of-criminal-proceedings-under-turkish-law/', 'text' => 'Transfer of criminal proceedings' ),
			array( 'href' => '/en/criminal-record-deletion-in-turkey-for-foreign-nationals/', 'text' => 'Criminal record deletion for foreign nationals' ),
			array( 'href' => '/en/immigration-deportation/', 'text' => 'Immigration and deportation' ),
		),
		'faq'      => array(
			array(
				'q' => 'Does an Interpol notice mean I will be arrested on landing in Istanbul?',
				'a' => 'A Red Notice is not a conviction. Arrest, extradition and entry-ban decisions are separate. Treaties, dual criminality and the political-offence exception are file-specific. There is no automatic “cannot enter” rule.',
			),
			array(
				'q' => 'Do I need a lawyer for an airport interview?',
				'a' => 'If you are interviewed as a suspect, Criminal Procedure Code safeguards apply, including counsel and an interpreter. A waiver of counsel must be recorded properly.',
			),
		),
	);
}
