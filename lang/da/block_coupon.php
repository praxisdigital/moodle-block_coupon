<?php
// SPDX-License-Identifier: GPL-3.0-or-later

$string['action:coupon:delete'] = 'Slet kupon';
$string['action:coupon:delete:confirm'] = 'Er du sikker på, at du vil slette denne kupon? Dette kan ikke fortrydes!';
$string['action:coursegrouping:delete'] = 'Slet gruppering';
$string['action:coursegrouping:details'] = 'Vis grupperingsoplysninger';
$string['action:coursegrouping:edit'] = 'Redigér gruppering';
$string['action:error:delete'] = 'Slet fejl';
$string['addcohortstoexisting'] = 'Tilføj brugergrupper til kupon? Hvis ikke markeret, er gamle brugergrupper unlinked først.';
$string['addcoursestoexisting'] = 'Tilføj kurser til kupon? Hvis ikke markeret, fjernes gamle kurser først.';
$string['addelement'] = 'Tilføj element';
$string['addpage'] = 'Tilføj side';
$string['affecteditems'] = 'Antal berørte';
$string['aligncenter'] = 'Centreret';
$string['alignleft'] = 'Venstre justering';
$string['alignment'] = 'Justering';
$string['alignment_help'] = 'Denne egenskab indstiller elementets vandrette justering. Nogle elementer understøtter måske ikke dette, mens andres opførsel kan være anderledes.';
$string['alignright'] = 'Højre justering';
$string['alphachannel'] = 'Alpha- kanal';
$string['alphachannel_help'] = 'Denne værdi bestemmer hvor gennemsigtigt billedet er. Du kan indstille alfakanalen fra 0 (helt gennemsigtig) til 1 (helt uigennemsigtig).';
$string['and'] = 'og';
$string['batchidselect'] = 'Parti-ID';
$string['mybatchidselect'] = 'Mit parti-ID';
$string['blockname'] = 'Kupon';
$string['button:continue'] = 'Fortsæt';
$string['button:next'] = 'Næste';
$string['button:save'] = 'Generér kuponer';
$string['button:submit_coupon_code'] = 'Indløs kupon';
$string['capitals'] = 'Store bogstaver/bogstaver';
$string['choose:courses:explain'] = 'Vælg det eller de kurser, du ønsker at tilmelde dig i nedenfor.<br/>
Denne kupon giver dig mulighed for at vælge {$a->maxamount} kursus (r).';
$string['claimee'] = 'Bruger, der har indløst kuponen';
$string['claimworkflow1_help'] = '1: oprindelige workflow: kuponer er altid hævdet eller afvist. I tilfælde af et krav, kuponkode vil blive gjort utilgængelig.';
$string['claimworkflow2_help'] = '2: udvidet workflow: kuponer er undertiden hævdet. Hvis en bruger forsøger at kræve en kursuskupon med et eller flere kurser, og brugeren allerede er tilmeldt alle linkede kurser,
Kravet vil ikke blive afsluttet, og kuponkoden vil forblive anvendelig.';
$string['claimworkflow:1'] = 'Standard (oprindelig)';
$string['claimworkflow:2'] = 'Udvidet (kuponkoder kan blive tilgængelige igen)';
$string['cleanup:confirm:confirmmessage'] = 'Ja, jeg vil slette kuponerne med disse muligheder';
$string['cleanup:confirm:header'] = 'Bekræft venligst følgende oprydningsmuligheder';
$string['clientref'] = 'Kundereference';
$string['request:batchname'] = 'Partinavn';
$string['request:batchname:invalid'] = 'Partinavne må ikke indeholde skråstreger (/), omvendte skråstreger (\\) eller kontroltegn.';
$string['request:batchname:toolong'] = 'Partinavne må højst være {$a} tegn lange.';
$string['request:batchname:plaintext'] = 'Indtast partinavnet som ren tekst.';
$string['request:accept:batchname'] = 'Anmodningen er godkendt. Endeligt parti-ID: {$a}';
$string['request:accept:deliveryfailed'] = 'Kuponerne i parti {$a} kunne ikke sendes via e-mail. Du kan prøve igen under Mislykkede leveringer.';
$string['request:delivery:busy'] = 'Anmodningen behandles allerede. Prøv igen, når siden er opdateret.';
$string['request:delivery:failedlist'] = 'Mislykkede leveringer';
$string['request:delivery:notpending'] = 'Der er ingen levering at prøve igen for denne anmodning.';
$string['request:delivery:resend'] = 'Send kuponerne igen';
$string['request:delivery:resent'] = 'Kuponerne er sendt. Endeligt parti-ID: {$a}';
$string['request:delivery:unavailable'] = 'Kuponerne kan ikke sendes igen, fordi det oprindelige parti eller modtageren ikke længere er tilgængelig.';
$string['privacy:metadata:block_coupon_requests:deliverydata'] = 'Oprindelige kupon-ID’er og godkendelsesbeskeden, som gemmes, indtil leveringen lykkes';
$string['privacy:metadata:block_coupon_requests:batchname'] = 'Partinavnet, som ansøgeren angav';
$string['privacy:metadata:block_coupon:batchid'] = 'Kuponens endelige parti-ID';
$string['th:displaybatchname'] = 'Partinavn';
$string['close'] = 'Lukket';
$string['cohort'] = 'brugergruppe';
$string['cohortcouponsettings'] = 'Kuponindstillinger for brugergrupper';
$string['cohortcouponsettings_help'] = 'Dette afsnit er for indstillinger specifikt relateret til brugergruppe kuponer';
$string['combinedpdf'] = 'Generer enkelt PDF';
$string['confirm:cohortinfo'] = 'Oplysninger om brugergruppen';
$string['confirm:coursegroupinginfo'] = 'Info om kursusgruppering';
$string['confirm:courseinfo'] = 'Kursusinfo';
$string['confirm_coupons_sent_body'] = '
Hej,<br /><br />

Alle de kuponer, du oprettede den {$a->timecreated}, er blevet sendt.<br /><br />

Venlig hilsen<br /><br />

Moodle-administratoren';
$string['confirm_coupons_sent_subject'] = 'Alle kuponer er blevet sendt';
$string['copy'] = 'Kopier';
$string['coupon:addinstance'] = 'Tilføj en ny kuponblok';
$string['coupon:administration'] = 'Administrer kuponblokken';
$string['coupon:claim:wronguser'] = 'Denne personlige kupon er <i>ikke</i> til dig.';
$string['coupon:cleanup:heading'] = 'Rene kuponer';
$string['coupon:cleanup:info'] = 'Brug denne formular til at vælge de kuponer, der skal slettes fra systemet.<br/>
<b>Advarsel:</b> Denne proces vil <i>slette</i> kuponer fra systemet. Når oprydningen er afsluttet, kan kuponerne ikke gendannes.';
$string['coupon:coursegrouping:heading'] = 'Indstil kursusgruppering';
$string['coupon:deleted'] = 'Kuponen er blevet slettet';
$string['coupon:expirationmethod'] = 'Udløbsmetode';
$string['coupon:expirationmethod_help'] = 'Udløbsmetode angiver, hvordan man anvender udløb for de genererede kuponer.<br/>
Følgende muligheder er tilgængelige:<ul>
<li>Ingen: kuponerne udløber ikke</li>
<li>Dato: Angiv udløbsdatoen</li>
<li>Varighed: Kuponer udløber efter den angivne tid (i forhold til oprettelsesdatoen)</li>
</ul>
Vær opmærksom på udløbne kuponer vil blive fjernet automatisk, når expration dato er passeret.
Ingen historik eller nogen arkivering vil blive gjort (med andre ord: fuld sletning uden mulighed for at få de fjernede poster genoprettet).
';
$string['coupon:expiresat'] = 'Kuponer udløber kl.';
$string['coupon:expiresin'] = 'Kuponer udløber efter';
$string['coupon:extendenrol'] = 'Tilmelding udvidelse kuponer';
$string['coupon:extendenrolments'] = 'Generer kuponer for at udvide kursustilmeldinger';
$string['coupon:extenrol:summary'] = 'Kupontype: {$a->coupontype}<br/>
Antal kuponer til at generere: {$a->amount}<br/>
Baggrund bruges til at generere kupon (er): {$a->logo}<br/>
Kuponer genereret af: {$a->owner}<br/>
Valgte kursus (er): {$a->courses}<br/>
Forlængelsesperiode: {$a->duration}<br/>
Send kupon(er) til: {$a->senddate}<br/>
Send kupon(er) til: {$a->recipient}<br/><br/>
E-mail-adresse: {$a->emailbody}<br/>
';
$string['coupon:generatecoupons'] = 'Generer en ny kupon';
$string['coupon:generator:processing'] = 'Genererer kuponer. Venligst stå ved, denne side opdateres automatisk.';
$string['coupon:inputcoupons'] = 'Brug en kupon til at abonnere';
$string['coupon:myaddinstance'] = 'Tilføj en ny kuponblok til siden My Moodle';
$string['coupon:send:fail'] = 'Afsendelse af e-mail mislykkedes! Årsag: {$a}';
$string['coupon:senddate:instant'] = 'Øjeblikkelig';
$string['coupon:timeframe'] = 'Type';
$string['coupon:type'] = 'Type';
$string['coupon:type:all'] = 'Alle';
$string['coupon:type:cohort'] = 'Tilmelding til brugergruppe';
$string['coupon:type:course'] = 'Kursustilmelding';
$string['coupon:type:coursegrouping'] = 'Tilmelding til kursusgruppering';
$string['coupon:type:enrolext'] = 'Forlængelse af tilmelding';
$string['coupon:used'] = 'Fjernelse';
$string['coupon:used:all'] = 'Alle kuponer';
$string['coupon:used:no'] = 'Kun ubrugte kuponer';
$string['coupon:used:yes'] = 'Kun brugte kuponer';
$string['coupon:user:heading'] = 'Brugerkonfiguration for {$a->firstname} {$a->lastname}';
$string['coupon:user:info'] = 'Brug formularen nedenfor til at konfigurere de muligheder og tilgængelige kurser, som denne brug kan anmode om kuponer til';
$string['coupon:viewallreports'] = 'Se kuponrapporter (for alle kuponer)';
$string['coupon:viewreports'] = 'Vis kuponrapporter for mine kuponer';
$string['coupon_mail_content'] = '<p>Hej {$a->fullname},</p>
<p>Du modtager denne besked, fordi der er genereret nye kuponer.<br/>
Du kan downloade kuponerne fra læringsplatformen.<br /><br />
Brug dette link til at hente dine kuponer: {$a->downloadlink}</p>
<p>Venlig hilsen<br /><br />
{$a->signoff}</p>';
$string['coupon_mail_csv_content'] = '
Kære ##to_gender## ##to_name##,<br /><br />

Du er for nylig blevet indskrevet til vores uddannelse ##course_fullnames##.
I løbet af kurset har du adgang til vores online læringsmiljø: ##site_name##.<br /><br />

I dette miljø, bortset fra kursusmaterialerne, vil du have mulighed for at netværke med medstuderende.
Kurset starter med en række forberedelsesopgaver, vi beder venligst om at se på dem
senest 3 (arbejds)dage før kurset starter.
Både du og læreren kan derefter anstændigt forberede sig til kurset.<br /><br />

Alle kursusmaterialer vil være tilgængelige for dig, senest 4 dage før kurset starter.
Det kan altid ske, at læreren beder om ekstra materialer, der skal tilføjes på et senere tidspunkt, for eksempel
efter en fysisk session. Hvis dette sker, vil du være abe at se dette i læringsmiljøet
Under møderne vil du ikke modtage noget trykt undervisningsmateriale, vi råder dig til at medbringe en bærbar computer og/eller tablet.<br /><br />

Kuponkoden du skal bruge for at tilmelde dig er: ##submission_code##<br/><br/>

Denne kupon er personlig og unik, og giver adgang til de relevante kurser for din uddannelse.
Læs venligst instruktionerne på kuponen omhyggeligt.<br /><br />

Hvis du har spørgsmål vedrørende oprettelse af en konto eller finder andre problemer, kan du kontakte helpdesk.
Oplysninger kan findes på Learning Environment.
Når ingen er til rådighed til at besvare dit spørgsmål, bedes du forlade dit navn, e-mail-adresse og telefonnummer bag og vi vil komme tilbage til dig som
hurtigst muligt.<br /><br />

Vi ønsker dig held og lykke på ruten.<br /><br />

Med venlig hilsen,<br /><br />

##site_name##';
$string['coupon_mail_csv_content_cohorts'] = '
Kære ##to_gender## ##to_name##,<br /><br />

Du er for nylig blevet tilmeldt vores kursus **INDSÆT KURSUSNAVN HER**.
I løbet af kurset har du adgang til vores online læringsmiljø: ##site_name##.<br /><br />

I dette miljø, bortset fra kursusmaterialerne, vil du have mulighed for at netværke med medstuderende.
Kurset starter med en række forberedelsesopgaver, vi beder venligst om at se på dem
senest 3 (arbejds)dage før kurset starter.
Både du og læreren kan derefter anstændigt forberede sig til kurset.<br /><br />

Alle kursusmaterialer vil være tilgængelige for dig, senest 4 dage før kurset starter.
Det kan altid ske, at læreren beder om ekstra materialer, der skal tilføjes på et senere tidspunkt, for eksempel
efter en fysisk session. Hvis dette sker, vil du være abe at se dette i læringsmiljøet
Under møderne vil du ikke modtage noget trykt undervisningsmateriale, vi råder dig til at medbringe en bærbar computer og/eller tablet.<br /><br />

Kuponkoden du skal bruge for at tilmelde dig er: ##submission_code##<br/><br/>

Denne kupon er personlig og unik, og giver adgang til de relevante kurser for din uddannelse.
Læs venligst instruktionerne på kuponen omhyggeligt.<br /><br />

Hvis du har spørgsmål vedrørende oprettelse af en konto eller finder andre problemer, kan du kontakte helpdesk.
Information kan findes i vores læringsmiljø.
Når ingen er til rådighed til at besvare dit spørgsmål, bedes du forlade dit navn, e-mail-adresse og telefonnummer bag og vi vil komme tilbage til dig som
hurtigst muligt.<br /><br />

Vi ønsker dig held og lykke på ruten.<br /><br />

Med venlig hilsen,<br /><br />

##site_name##';
$string['coupon_mail_extend_content'] = 'Kære ##to_gender## ##to_name##,<br /><br />

Du er blevet indskrevet til vores uddannelse ##course_fullnames## og er blevet tildelt og forlængelse.
Du har allerede adgang til vores online læringsmiljø: ##site_name##.<br /><br />
Din forlængelse er ##extensionperiod##.<br /><br />

Du finder kuponen til at udvide adgangen til kurset vedhæftet. Denne kupon er personlig og unik, og udvider adgangen til de relevante kurser for din uddannelse.
Læs venligst instruktionerne på kuponen omhyggeligt.<br /><br />

Hvis du har spørgsmål vedrørende eventuelle problemer, kan du kontakte helpdesk.
Information kan findes i vores læringsmiljø.
Når ingen er til rådighed til at besvare dit spørgsmål, bedes du forlade dit navn, e-mail-adresse og telefonnummer bag og vi vil komme tilbage til dig som
hurtigst muligt.<br /><br />

Med venlig hilsen,<br /><br />

##site_name##';
$string['coupon_mail_subject'] = 'Moodle-kupon genereret';
$string['coupon_notification_content'] = '<p>De(n) kupon(er), du har anmodet om, er blevet genereret<br/>
Du skal have modtaget en e-mail med linket til at downloade de genererede kuponer.<br/>
Du kan også vælge at downloade dine kuponer direkte ved at klikke på {$a->downloadlink}</p>
';
$string['coupon_notification_subject'] = 'Kuponer genereret!';
$string['coupon_recipients_desc'] = 'Den uploadede CSV-fil skal indeholde følgende kolonner i vilkårlig rækkefølge: E-mail, Gender, Name.<br/>
Der genereres en kupon til hver person i filen, og kuponen sendes til personen via e-mail.<br/>
Bemærk, at en baggrundsopgave genererer kuponerne, så de bliver <i>ikke</i> oprettet med det samme.
Det kan tage tid at generere kuponerne, især når filen indeholder mange brugere.';
$string['coupons:cleaned'] = 'I alt {$a} kuponer er blevet renset / fjernet';
$string['coupons:deleted:partial'] = '{$a->r} af {$a->n} kuponer blev ikke fjernet på grund af dem at være knyttet til en person.';
$string['coupons:deleted:success'] = 'Kuponer med succes fjernet';
$string['coupons_generated'] = '<p>Dine kuponer er blevet genereret.<br/>
Du skal have modtaget en e-mail med linket til at downloade de genererede kuponer.<br/>
Du kan også vælge at downloade dine kuponer direkte ved at klikke på {$a}.</p>';
$string['coupons_generated_codes_only'] = '<p>Din kuponkode(r) er blevet genereret.<br/>
Fordi du har valgt kun at generere koderne, vil du ikke modtage en e-mail<br/>
Du kan bruge oversigten til (u)brugte kuponer med et specifikt filter på batch-id\'et til at downloade en oversigt over de genererede koder.</p>';
$string['coupons_ready_to_send'] = 'Din(e) kupon(er) er genereret og vil blive sendt på den indtastede dato.<br />
 Du vil modtage en bekræftelses-e-mail, når alle kuponer er blevet sendt.';
$string['coupons_sent'] = 'Dine kuponer er blevet genereret. Inden for flere minutter vil du modtage en e-mail med kuponerne i vedhæftede filer.';
$string['course'] = 'Kursus';
$string['coursecouponsettings'] = 'Indstillinger for kursuskupon';
$string['coursecouponsettings_help'] = 'Dette afsnit er for indstillinger specifikt relateret til kursuskuponer';
$string['coursegrouping'] = 'Kursusgruppering';
$string['coursegrouping-details'] = 'Detaljer om kursusgruppering';
$string['courseimage'] = 'Kursusets billede: {$a}';
$string['coursenaming'] = 'Navngivning af bane';
$string['coursenaming_help'] = 'Denne indstilling angiver, om vi bruger kurset kortnavn eller fuldnavn';
$string['crcohorts'] = 'Valgbare brugergrupper';
$string['crcohorts_help'] = 'Vælg de brugergrupper her, som en anmodningsbruger kan anmode om kuponer til.<br/>
Vær opmærksom på, hvad der er konfigureret her! Indstilling af brugergrupper betyder, at brugeren kan anmode om brugergruppekuponer, der skal genereres.<br/>
';
$string['createtemplate'] = 'Opret skabelon';
$string['currentdate'] = 'Nuværende dato';
$string['dateformat'] = 'Datoformat';
$string['dateformat_help'] = 'Dette er formatet for den dato, der vises';
$string['dateitem'] = 'Dato';
$string['dateitem_help'] = 'Dette vil være den dato, der udskrives på skabelonen';
$string['days_access'] = '{$a} dage';
$string['default-coupon-page-template-botleft'] = '<ol>
<li>Opret en konto på {site_url}</li>
<li>Du modtager en e-mail med et bekræftelseslink. Klik på linket for at aktivere din konto.</li>
<li>Indtast din kuponkode i kuponblokken i Moodle.</li>
<li>God fornøjelse med kurset!</li>
</ol>';
$string['default-coupon-page-template-botright'] = '<ol>
<li>Log ind på {site_url}</li>
<li>Indtast din kuponkode i kuponblokken i Moodle.</li>
<li>God fornøjelse med kurset!</li>
</ol>';
$string['default-coupon-page-template-main'] = 'Med denne kupon kan du aktivere adgang til følgende læringsmoduler:<br/>
{courses} ({role})<br/><br/>
Du har adgang til modulet i {accesstime}.<br/><br/>
Brug denne kuponkode til at aktivere din adgang:<br/>
{coupon_code}';
$string['delete:coursegrouping:confirmmessage'] = 'Jeg vil slette denne kursusgruppering';
$string['delete:coursegrouping:header'] = 'Bekræft sletning af kursusgruppering';
$string['delete:coursegrouping:successmsg'] = 'Kursusgruppering slettet med succes';
$string['delete:request:confirmmessage'] = 'Jeg ønsker at slette denne anmodning';
$string['delete:request:description'] = 'todo: skal være renderable/skabelonbaseret';
$string['delete:request:header'] = 'Slet min kuponanmodning';
$string['delete:request:title'] = 'Slet min kuponanmodning';
$string['delete:requestuser:confirmmessage'] = 'Ja, jeg ønsker at slette denne bruger';
$string['delete:requestuser:description'] = 'Dette vil slette muligheden for at anmode om kuponer til brugeren <b>{$a->firstname} {$a->lastname}</b>.<br/>
Processen er irreversibel, men du kan altid konfigurere denne bruger ved at tilføje ham eller hende til de tilladte brugere.';
$string['delete:requestuser:header'] = 'Slet kuponanmodningsbruger';
$string['delete:requestuser:notfound'] = 'Brugeren med adgang til at anmode om kuponer blev ikke fundet. Linket kan være forældet.';
$string['deletecertpage'] = 'Slet side';
$string['deleteconfirm'] = 'Slet bekræftelse';
$string['deletecoupons'] = 'Slet kuponer';
$string['deletecouponsconfirm'] = 'Du vil nu fjerne flere kuponer. Vær opmærksom på at denne destruktive handling ikke kan fortrydes.<br/>Er du sikker på, at du vil fortsætte?';
$string['deleteelement'] = 'Slet element';
$string['deleteelementconfirm'] = 'Er du sikker på, at du vil slette dette element?';
$string['deleteissuedcertificates'] = 'Slet udstedte certifikater';
$string['deletepageconfirm'] = 'Er du sikker på, at du vil slette denne side?';
$string['deletetemplateconfirm'] = 'Er du sikker på, at du vil slette denne skabelon?';
$string['description'] = 'Varebeskrivelse';
$string['download-sample-csv'] = 'Hent prøve CSV- fil';
$string['downloadcoupons:buttontext'] = 'Klik her for at starte din download';
$string['downloadcoupons:text'] = '<div>Du kan downloade dine kuponer ved at klikke på linket nedenfor.<br/>
Bemærk venligst, at du kun kan downloade dette arkiv eller PDF <i>én gang</i><br/>
Så snart du har downloadet den relaterede fil <i>vil</i> slettes.<br/>
{$a}
</div>';
$string['duplicate'] = 'Duplikér';
$string['duplicateconfirm'] = 'Duplikatbekræftelse';
$string['duplicatetemplateconfirm'] = 'Er du sikker på, at du vil kopiere denne skabelon?';
$string['editcohortcoupon:add:desc'] = 'Tilføj følgende brugergrupper til denne kupon';
$string['editcohortcoupon:known'] = 'Eksisterende kuponkohorter';
$string['editcohortcoupon:known:desc'] = 'Fjern markeringen af de eksisterende brugergrupper for denne kupon, der ikke bør opbevares';
$string['editcohorts'] = 'Rediger kuponkohorter';
$string['editcoursecoupon:add:desc'] = 'Tilføj følgende kurser til denne kupon';
$string['editcoursecoupon:known'] = 'Eksisterende kuponkurser';
$string['editcoursecoupon:known:desc'] = 'Fjern markeringen af de eksisterende kurser for denne kupon, der ikke bør beholdes';
$string['editcourses'] = 'Rediger kuponkurser';
$string['editelement'] = 'Redigér element';
$string['edittemplate'] = 'Redigér skabelon';
$string['element:bgimage'] = 'Baggrundsbillede';
$string['element:border'] = 'Kant';
$string['element:code'] = 'Kuponkode';
$string['element:cohort'] = 'Kohortnavn(e)';
$string['element:course'] = 'Kursusnavn(e)';
$string['element:date'] = 'Dato';
$string['element:image'] = 'Billede';
$string['element:personname'] = 'Navn (person)';
$string['element:qrcode'] = 'QR-kode';
$string['element:text'] = 'Tekst';
$string['element:text:templatevars'] = 'Definer din tekstblok nedenfor. Du kan bruge følgende valgfrie skabelonvariabler: {$a}';
$string['elementheight'] = 'Højde';
$string['elementheight_help'] = 'Angiv højden på elementet. Hvis \'0\' er tilladt, beregnes det automatisk.';
$string['elementname'] = 'Elementnavn';
$string['elementname_help'] = 'Dette vil være det navn der bruges til at identificere dette element når et certifikat redigeres. Bemærk: dette vil ikke blive vist på PDF\' en.';
$string['elementplugins'] = 'Element- plugins';
$string['elements'] = 'Elementer';
$string['elements_help'] = 'Dette er listen over elementer, der vil blive vist på certifikatet.

Bemærk: Elementerne gengives i denne rækkefølge. Rækkefølgen kan ændres ved hjælp af pilene ved siden af hvert element.';
$string['elementwidth'] = 'Bredde';
$string['elementwidth_help'] = 'Angiv bredden af elementet. Hvis \'0\' er tilladt, beregnes det automatisk.';
$string['email:templatevars'] = 'Definer dit e-mail-indhold nedenfor. Du kan bruge følgende valgfrie skabelonvariabler: {$a}';
$string['emailbody'] = 'E-mail-adresse';
$string['enrolperiod:extension'] = 'i perioden {$a}';
$string['enrolperiod:indefinite'] = '<i>Ubestemt</i>';
$string['err:batchid'] = 'Partinavnet er allerede i brug. Vælg et andet navn, eller lad feltet stå tomt.';
$string['err:bulkaction:typ:diff:msg'] = 'Bulk handling kan ikke gennemføres på grund af det faktum, at de valgte kuponer har forskellige typer.<br/>Dette sker, når nogle af de udvalgte kuponer har kursusopgaver, mens nogle af de andre kuponer har kohortopgaver.';
$string['err:bulkaction:typ:diff:title'] = 'Kan ikke fuldføre massehandling';
$string['err:choose:atleastone'] = 'Vælg et kursus';
$string['err:choose:maxamount'] = 'Du har kun lov til at vælge {$a} kursus(mer) i alt';
$string['err:codesize:left'] = 'Kodestørrelsesfejl: for {$a->want} kuponer af {$a->size} tegn har vi {$a->left} slots tilbage (i betragtning af de aktuelle tegnindstillinger)';
$string['err:coupon:editcohorts:nclaimed'] = 'Kan ikke redigere kuponkohorter: {$a->claimed} kuponer er allerede blevet krævet.';
$string['err:coupon:editcohorts:ntypes'] = 'Kan ikke redigere kuponkohorter: Dit valg indeholder også kuponer af følgende typer: {$a}.';
$string['err:coupon:editcourses:nclaimed'] = 'Kan ikke redigere kupon kurser: {$a->claimed} kuponer er allerede blevet hævdet.';
$string['err:coupon:editcourses:ntypes'] = 'Kan ikke redigere kupon kurser: dit valg indeholder også kuponer af følgende typer: {$a}.';
$string['err:coupon:generic'] = 'Noget gik galt. Kontakt venligst systemadministratoren';
$string['err:download-not-exists'] = 'Det arkiv, du vil downloade, findes ikke længere<br/>
Du har sandsynligvis allerede downloadet arkivet.<br/>
Hvis du er helt sikker på, at du har <i>ikke</i> downloadet de genererede kuponer selv, bedes du kontakte systemadministratoren.';
$string['err:editcoupon:notcohortcoupon'] = 'Impliceret kupon er ikke en kohorttype kupon: kan ikke fortsætte';
$string['err:editcoupon:notcoursecoupon'] = 'Impliceret kupon er ikke en kursustype kupon: kan ikke fortsætte';
$string['err:expiration:date'] = 'Udløbsdato er ugyldig (skal være efter {$a})';
$string['err:flags:nonumericonly'] = 'Kun tal kuponkoder ikke tilladt';
$string['err:idnumber-not-unique'] = 'ID-nummer skal være unikt';
$string['err:myrequests:finalized'] = 'Denne anmodning om kupon er allerede afsluttet.';
$string['err:not-a-requestuser'] = 'Du har ikke tilstrækkelige rettigheder til at få adgang til denne side';
$string['err:overflow'] = 'Mere end {$a} resultater fundet for din søgning: indsnævr din søgning';
$string['err:revert:params'] = 'Utilstrækkelige parametre angivet (forvent: procid eller modid)';
$string['err:revertcohortmod:sourcecohortnotexists'] = 'Kan ikke vende tilbage: original brugergruppe eksisterer ikke længere';
$string['err:revertcohortmod:targetcohortnotexists'] = 'Kan ikke vende tilbage: målkohorten eksisterer ikke længere';
$string['err:revertcoursemod:sourcecoursenotexists'] = 'Kan ikke vende tilbage: originalt kursus eksisterer ikke længere';
$string['err:revertcoursemod:targetcoursenotexists'] = 'Kan ikke vende tilbage: målforløbet eksisterer ikke længere';
$string['err:tab:enablemycouponsforru'] = '"Mine kuponer" er ikke aktiveret til visning.';
$string['err:tab:enablemyprogressforru'] = 'Aktivér "min fremgang"';
$string['err:template:delete'] = 'Skabelon kunne ikke slettes';
$string['err:template:duplicate'] = 'Skabelon kunne ikke duplikeres';
$string['error:already-enrolled-in-cohorts'] = 'Du er allerede indskrevet i alle brugergrupper';
$string['error:already-enrolled-in-courses'] = 'Du er allerede indskrevet på alle kurser';
$string['error:alternative_email_invalid'] = 'Hvis du har markeret \'brug alternativ e-mail\', skal dette felt indeholde en gyldig e-mail-adresse.';
$string['error:alternative_email_required'] = 'Hvis du har markeret \'brug alternativ e-mail\', er dette felt påkrævet.';
$string['error:cohort-not-found'] = 'Brugergruppen blev ikke fundet';
$string['error:cohort_sync'] = 'Der opstod en fejl under forsøget på at synkronisere brugergrupperne. Kontakt support.';
$string['error:coupon:generator'] = 'Der opstod fejl i generatoren:<br/>{$a}';
$string['error:coupon_already_used'] = 'Kuponen med denne kode er allerede blevet brugt.';
$string['error:coupon_already_used_other'] = 'Kuponen med denne kode er allerede blevet brugt af en anden.';
$string['error:coupon_already_used_self'] = 'Kuponen med denne kode er allerede blevet brugt af dig.';
$string['error:coupon_amount-recipients-both-set'] = 'Angiv et antal kuponer for at generere ELLER en csv liste over modtagere.';
$string['error:coupon_amount-recipients-both-unset'] = 'Enten dette felt eller feltet Modtagere skal angives.';
$string['error:coupon_amount_too_high'] = 'Indtast en amonut mellem {$a->min} og {$a->max}.';
$string['error:coupon_reserved'] = 'Kuponen med denne kode er reserveret til en anden bruger.';
$string['error:course-coupons-not-copied'] = 'Der opstod en fejl under forsøget på at kopiere kuponkurser til den nye kupon_kurser tabel. Kontakt support.';
$string['error:course-not-found'] = 'Kurset kunne ikke findes.';
$string['error:group-not-found'] = 'Gruppe ikke fundet';
$string['error:grouping-not-found'] = 'Gruppering ikke fundet';
$string['error:invalid_coupon_code'] = 'Du har indtastet en ugyldig kuponkode.';
$string['error:invalid_email'] = 'Indtast venligst en gyldig e-mail adresse.';
$string['error:missing_cohort'] = 'brugergruppen(e) der er knyttet til denne kupon eksisterer ikke længere. Kontakt venligst support.';
$string['error:missing_course'] = 'Kurset, der er knyttet til denne kupon, findes ikke længere. Kontakt support.';
$string['error:missing_group'] = 'Den eller de grupper, der er knyttet til denne kupon, findes ikke længere. Kontakt venligst support.';
$string['error:moodledata_not_writable'] = 'Din moodledata/coupon_logos-mappe kan ikke skrives. Rett venligst dine tilladelser.';
$string['error:myrequests:user'] = 'Du må ikke udføre denne anmodning på vegne af en anden person';
$string['error:no-more-course-choices'] = 'Du har ikke flere kurser at vælge imellem.<br/>
Det ser ud til, at du allerede er tilmeldt alle kurser, som denne kupon er gyldig til.<br/>
<br/>Hvis du mener, at dette er forkert, skal du kontakte systemadministratoren.';
$string['error:no_coupons_submitted'] = 'Ingen af dine kuponer er blevet brugt endnu.';
$string['error:nopermission'] = 'Du har ingen tilladelse til at gøre dette';
$string['error:numeric_only'] = 'Dette felt skal være numerisk.';
$string['error:plugin_disabled'] = 'Cohort_ sync plugin er blevet deaktiveret. Kontakt venligst support.';
$string['error:recipients-columns-missing'] = 'Filen kunne ikke valideres. Er du sikker på at du har indtastet de rigtige kolonner og separator?<br/>
Følgende kolonner <i>skal</i> være til stede i første række med navnet nøjagtigt som angivet: {$a}';
$string['error:recipients-email-invalid'] = 'E- mail- adressen {$a->email} er ugyldig. Rett den venligst i csv- filen.';
$string['error:recipients-empty'] = 'Indtast venligst mindst én bruger.';
$string['error:recipients-extension'] = 'Du kan kun uploade .csv filer.';
$string['error:recipients-invalid'] = 'Filen kunne ikke valideres. Er du sikker på at du har indtastet de rigtige kolonner og separator?';
$string['error:recipients-max-exceeded'] = 'Din csv-fil har overskredet maksimum 10.000 kuponbrugere. Begræns det venligst.';
$string['error:required'] = 'Dette felt er påkrævet.';
$string['error:sessions-expired'] = 'Din session er udløbet. Prøv igen.';
$string['error:unable_to_enrol'] = 'Der opstod en fejl, mens du forsøgte at tilmelde dig det nye kursus. Kontakt venligst support.';
$string['error:validate-courses'] = 'Kursusvalideringsfejl:
{$a}';
$string['error:validate-groupings'] = 'Gruppering af valideringsfejl:<br/>{$a}';
$string['error:wrong_code_length'] = 'Indtast et tal mellem 6 og 32.';
$string['error:wrong_doc_page'] = 'Du forsøger at få adgang til en side, der ikke findes.';
$string['error:wrong_image_size'] = 'Den uploadede baggrund har ikke den ønskede størrelse. Upload venligst et billede med et forhold på 210 mm x 297 mm.';
$string['event:coupon:cohortreplaced'] = 'Kupon brugergruppe erstattet';
$string['event:coupon:coursereplaced'] = 'Kupon kursus erstattet';
$string['event:coupon:used'] = 'Kuponen blev indløst';
$string['eventelementcreated'] = 'Skabelonelement oprettet';
$string['eventelementdeleted'] = 'Skabelonelement slettet';
$string['eventelementupdated'] = 'Skabelonelement opdateret';
$string['eventpagecreated'] = 'Skabelonside oprettet';
$string['eventpagedeleted'] = 'Skabelonside slettet';
$string['eventpageupdated'] = 'Skabelonside opdateret';
$string['eventtemplatecreated'] = 'Skabelon oprettet';
$string['eventtemplatedeleted'] = 'Skabelon slettet';
$string['eventtemplateupdated'] = 'Skabelon opdateret';
$string['exampledatawarning'] = 'Nogle af disse værdier kan bare være et eksempel for at sikre placering af elementerne er muligt.';
$string['excluding'] = 'undtagen {$a}';
$string['expiration:date'] = 'Dato';
$string['expiration:duration'] = 'Varighed';
$string['expiration:none'] = 'Ingen';
$string['expirydate'] = 'Udløbsdato';
$string['extendaccess'] = '{$a} ekstra';
$string['extendenrol:abort-no-users'] = 'Fejl: Ingen brugere er fundet, for hvilke tilmeldinger kan udvides<br/>
Brugere kan enten alle være tilmeldt på ubestemt tid eller ingen brugere er fundet til dette kursus / disse kurser.';
$string['extendusers:recipient'] = 'Modtagere';
$string['extendusers:recipient:me'] = 'Mig selv';
$string['extendusers:recipient:users'] = 'Indiceret bruger(e)';
$string['extendusers:recipient_help'] = 'Denne indstilling angiver, hvem der vil modtage kuponkoderne eller filerne';
$string['findbatches:noselectionstring'] = 'Ingen partier valgt endnu';
$string['findbatches:placeholder'] = '... vælg partier ...';
$string['findcohortcourses:noselectionstring'] = 'Intet valg endnu';
$string['findcohorts:noselectionstring'] = 'ingen brugergruppe(r) valgt endnu';
$string['findcohorts:placeholder'] = '... vælg brugergruppe(r) ...';
$string['findcourses'] = 'Tilladte kurser';
$string['findcourses:noselectionstring'] = 'Ingen kurser er valgt endnu';
$string['findcourses:placeholder'] = '... vælge bane(r) ...';
$string['findcourses_help'] = 'Kurserne valgt / tilføjet her vil være de eneste kurser brugeren vil få lov til at generere kuponer til<br/>
Noter dig <i>har</i> at foretage et valg. Det er ikke muligt at lade dette felt være tomt, så alle kurser kan vælges';
$string['findusers:noselectionstring'] = 'ingen bruger valgt endnu';
$string['findusers:placeholder'] = '... vælg bruger ...';
$string['font'] = 'Skrifttype';
$string['font_help'] = 'Skrifttypen der bruges ved generering af dette element.';
$string['fontcolour'] = 'Farve';
$string['fontcolour_help'] = 'Farven på skrifttypen.';
$string['fontsize'] = 'Størrelse';
$string['fontsize_help'] = 'Størrelsen på skrifttypen i punkter.';
$string['forcelogo_exp'] = '<i>Hvis logovalg er deaktiveret for denne bruger, kan du <b>skal</b> Vælg et standardlogo i rullemenuen for at anvende på alle kuponer, som denne bruger har anmodet om</i>';
$string['forcerole_exp'] = '<i>Hvis rollevalg er deaktiveret for denne bruger, skal du <b>skal</b> Vælg en standardrolle i rullemenuen for at anvende på alle kuponer, som denne bruger har anmodet om</i>';
$string['generator:export:mail:body'] = 'Kære {$a->fullname},<br /><br />
Du modtager denne besked, fordi der har været nyligt genererede kuponer.<br/>
Kuponerne kan downloades fra {$a->downloadlink} (kræver login til Moodle).<br />
Bemærk venligst, at dette link kun kan bruges én gang. Når du har downloadet de genererede kuponer, kan dette link ikke længere bruges.<br />
Med venlig hilsen,<br /><br />
{$a->signoff}';
$string['generator:export:mail:subject'] = 'Kuponer klar til download';
$string['generator:extendenrolment:invalidcourse'] = 'Ugyldigt kursus';
$string['generator:uselogo'] = 'Opret PDF ved hjælp af et logo (og statiske tekster)';
$string['generator:usetemplate'] = 'Opret PDF fra en skabelon';
$string['generatorsettings'] = 'Indstillinger for kodegenerator';
$string['generatortype'] = 'Kildemetode';
$string['heading:administration'] = 'Håndter';
$string['heading:amountForm'] = 'Indstillinger for beløb';
$string['heading:cohortandvars'] = 'Vælg kuponvariabler, brugergruppe(r) og indskrivningsvariabler';
$string['heading:cohortlinkcourses'] = 'Link kurser til brugergruppe(r)';
$string['heading:coupon_type'] = 'Type kupon';
$string['heading:courseandvars'] = 'Vælg kuponvariabler, kursus(r) og kursustilmeldingsvariabler';
$string['heading:coursegroupingandvars'] = 'Vælg kuponvariabler, kursusgruppering og tilmeldingsvariabler';
$string['heading:coursegroups'] = 'Forbind kursusgrupper til udvalgte kurser';
$string['heading:csvForm'] = 'CSV- indstillinger';
$string['heading:expiration_settings'] = 'Udløbsindstillinger';
$string['heading:extendenrolment'] = 'Tilmeldingsforlængelse';
$string['heading:general_settings'] = 'Seneste indstillinger';
$string['heading:generatecoupons'] = 'Generer kuponer';
$string['heading:generatormethod'] = 'Vælg, hvordan du vil generere kuponer';
$string['heading:imageupload'] = 'Upload billede';
$string['heading:info'] = 'Indkøbskurv';
$string['heading:input_cohorts'] = 'Vælg brugergruppe(r)';
$string['heading:input_coupon'] = 'Indtast kuponkode';
$string['heading:input_course'] = 'Vælg kursus(er)';
$string['heading:input_groups'] = 'Vælg grupper';
$string['heading:inputcoupons'] = 'Indtast kuponkode';
$string['heading:label_instructions'] = 'Vejledning';
$string['heading:mailsettings'] = 'E-mail indstillinger';
$string['heading:manualForm'] = 'Manuelle indstillinger';
$string['height'] = 'Højde';
$string['height_help'] = 'Dette er PDF’ens højde i mm. A4 er 297 mm højt, og det amerikanske Letter-format er 279 mm højt.';
$string['here'] = 'her';
$string['image'] = 'Billede';
$string['import:voucher:confirm'] = 'Importér data fra block_voucher';
$string['import:voucher:desc'] = 'Importer alle tilgængelige og gældende kupondata fra block_voucher.<br/>
Vi vil (prøv at) importere alle kuponer, linkede kursus / brugergruppe data, e-mail skabeloner og PDF skabeloner, selv om
vi kan <i>ikke</i> garantere en fuld import uden fejl.<br/>
Det er dog mest sandsynligt, at import af de grundlæggende kuponkoder og sammenkædede data lykkes uden problemer.';
$string['indefinite'] = 'Ubestemt';
$string['intfsettings'] = 'Grænsefladeindstillinger';
$string['invalidcode'] = 'Ugyldig kode angivet.';
$string['invalidcolour'] = 'Ugyldig farve valgt, indtast venligst et gyldigt HTML- farvenavn, eller en sekscifret eller trecifret hexadecimal farve.';
$string['invalidelementwidthorheightnotnumber'] = 'Indtast venligst et gyldigt nummer.';
$string['invalidelementwidthorheightzeroallowed'] = 'Indtast et tal større end eller lig med 0.';
$string['invalidelementwidthorheightzeronotallowed'] = 'Indtast et tal større end 0.';
$string['invalidheight'] = 'Højden skal være et gyldigt tal større end 0.';
$string['invalidmargin'] = 'Marginen skal være et gyldigt tal større end 0.';
$string['invalidposition'] = 'Vælg et positivt tal for position {$a}.';
$string['invalidwidth'] = 'Bredden skal være et gyldigt tal større end 0.';
$string['knowncourses'] = 'Kendte kurser';
$string['label:alternative_email'] = 'Alternativ e-mail';
$string['label:alternative_email_help'] = 'Send kuponer som standard til denne e-mailadresse.';
$string['label:api_enabled'] = 'Aktivér API';
$string['label:api_enabled_desc'] = 'Kupon-API’et gør det muligt at generere kuponer fra et eksternt system.';
$string['label:api_password'] = 'API- adgangskode';
$string['label:api_password_desc'] = 'Den adgangskode, der kan bruges til at generere en kupon ved hjælp af API.';
$string['label:api_user'] = 'API-bruger';
$string['label:api_user_desc'] = 'Det brugernavn, der kan bruges til at generere en kupon ved hjælp af API.';
$string['label:batchid'] = 'Partinavn';
$string['label:batchid_help'] = 'Giv partiet et navn, så du kan identificere det senere.<br/>
Partinavnet gør det lettere at finde de genererede kuponer igen.<br/>
Hvis du ikke indtaster et navn, genereres det automatisk.';
$string['label:buttonclass'] = 'Knap/link-klasse';
$string['label:buttonclass_desc'] = 'Vælg knapklasse; dette påvirker måden links vises på';
$string['label:ccactivatesuspended'] = 'Genaktivere suspenderede tilmeldinger (kun kursuskuponer)?';
$string['label:ccactivatesuspended_help'] = 'Hvis en bruger forsøger at indløse en kuponkode og allerede har en <i>suspenderet</i> tilmelding til kurset, justerer og genaktiverer indstillingen brugerens tilmelding. Startdato og varighed justeres også, hvis det er relevant. Hvis indstillingen er slået fra, ændres suspenderede tilmeldinger ikke.';
$string['label:ccupdateactiveenrolments'] = 'Opdatere aktivere tilmeldinger?';
$string['label:ccupdateactiveenrolments_help'] = 'Hvis aktiveret, vil eksisterende tilmeldinger blive opdateret (dvs. detaljerne for tilmeldingen som start- og slutdato vil blive opdateret, hvis det er relevant)';
$string['label:claimworkflow'] = 'Kupon hævder workflow';
$string['label:claimworkflow_help'] = 'Denne indstilling ændrer processen med at kræve kuponer. I øjeblikket fungerer dette KUN for kursustypekuponer. Definerede arbejdsgange:<br/>{$a}';
$string['label:cleanupage'] = 'Maksimal alder?';
$string['label:cleanupage_help'] = 'Indtast den maksimale alder for en ubrugt kupon, før den fjernes';
$string['label:cohort'] = 'Brugergruppe';
$string['label:connected_courses'] = 'Tilsluttet(e) bane(r)';
$string['label:coupon_amount'] = 'Antal kuponer';
$string['label:coupon_amount_help'] = 'Dette er mængden af kuponer, der vil blive genereret. Brug dette felt ELLER feltmodtagerne, ikke begge.';
$string['label:coupon_code'] = 'Kuponkode';
$string['label:coupon_code_flags'] = 'Kodegeneratorflag';
$string['label:coupon_code_flags_help'] = 'Vælg standard tegnsæt til brug, når du genererer kuponkoder';
$string['label:coupon_code_help'] = 'Kuponkoden er den unikke kode, som er knyttet til hver enkelt kupon. Du kan finde denne kode på din kupon.';
$string['label:coupon_code_length'] = 'Kodelængde';
$string['label:coupon_code_length_help'] = 'Antal tegn i kuponkoden.';
$string['label:coupon_cohorts'] = 'brugergruppe(er)';
$string['label:coupon_cohorts_help'] = 'Vælg den ene eller flere brugergrupper, som dine brugere vil blive tilmeldt.';
$string['label:coupon_connect_course'] = 'Tilføj bane(r)';
$string['label:coupon_connect_course_help'] = 'Vælg alle kurser, du ønsker at tilføje til brugergruppen.
 <br /><b><i>Bemærk: </i></b>Alle brugere, der allerede er indskrevet i denne brugergruppe, vil også blive indskrevet i de udvalgte kurser!';
$string['label:coupon_courses'] = 'Kursus(er)';
$string['label:coupon_courses_help'] = 'Vælg de kurser, dine brugere vil blive tilmeldt.';
$string['label:coupon_email'] = 'E-mail adresse';
$string['label:coupon_email_help'] = 'Dette er den e-mail-adresse, de genererede kuponer vil blive sendt til.';
$string['label:coupon_groups'] = 'Tilføj gruppe(r)';
$string['label:coupon_groups_help'] = 'Vælg de grupper, du ønsker, at dine brugere skal være tilmeldt ved tilmelding til kurserne.';
$string['label:coupon_recipients'] = 'Modtagere';
$string['label:coupon_recipients_help'] = 'Med dette felt kan du uploade en csv-fil med brugere.';
$string['label:coupon_recipients_txt'] = 'Modtagere';
$string['label:coupon_recipients_txt_help'] = 'I dette felt kan du foretage dine endelige ændringer i den uploadede csv-fil.';
$string['label:coupon_role'] = 'Rolle';
$string['label:coupon_role_help'] = 'Vælg den rolle, som kuponer skal konfigureres med, eller lad være tom for den konfigurerede standard (normalt studerende).';
$string['label:coupon_type'] = 'Generer kupon (er) for';
$string['label:coupon_type_help'] = 'Kuponerne vil blive genereret baseret på enten kurset eller en eller flere brugergrupper.';
$string['label:coursedisplay'] = 'Navngivning af banevisning';
$string['label:coursedisplay_help'] = 'Kursusnavne vises i forskellige (kupon) oversigter ved hjælp af den konfigurerede navngivningskonvention';
$string['label:coursefullname'] = 'Kursets fulde navn(e)';
$string['label:coursenameappendidnumber'] = 'Medtag id- nummer i navngivning af kursusvisning?';
$string['label:coursenameappendidnumber_help'] = 'Hvis indstillet, vil id-nummeret for kurset, hvis det er til stede, blive vedlagt kursets navngivning.';
$string['label:courseshortname'] = 'Kort(e) banenavn(e)';
$string['label:current_image'] = 'Nuværende kupon baggrund';
$string['label:date_send_coupons'] = 'Send dato';
$string['label:date_send_coupons_help'] = 'Dato kuponer vil blive sendt til modtageren (e).';
$string['label:defaultenrolmentperiod'] = 'Standard tilmeldingsperiode';
$string['label:defaultenrolmentperiod_help'] = 'Sæt til 0 for ubegrænset tilmelding';
$string['label:defaultgeneratecodesonly'] = 'Standard for "kun generere koder"';
$string['label:defaultgeneratecodesonly_help'] = 'Dette vil fungere som standardindstillingen for generatoren for "kun generere koder"';
$string['label:defaultlogo'] = 'Standard logo';
$string['label:defaultlogo_help'] = 'Vælg det logo, der vil blive tvunget på alle kuponer til denne bruger';
$string['label:defaultrole'] = 'Standardrolle';
$string['label:defaultrole_help'] = 'Dette vil være standardrollen, som brugerne vil blive tildelt, når de hævder en kupon';
$string['label:displayinputhelp'] = 'Vis kuponindtastningshjælpetekst';
$string['label:displayinputhelp_help'] = 'Aktivér denne indstilling for at vise en tekst for slutbrugere over kuponfeltet.';
$string['label:displayregisterhelp'] = 'Vis registreringshjælpetekst';
$string['label:displayregisterhelp_help'] = 'Aktivér denne indstilling for at vise en hjælpetekst til registrering for den ikke- registrerede slutbruger.<br/>
Dette vil vise en kort forklaring over linket i blok brugere kan klikke for at registrere en ny konto med en kupon kode.';
$string['label:email_body'] = 'E-mail besked';
$string['label:email_body_help'] = 'Den e-mail, der vil blive sendt til modtagerne af kuponerne.';
$string['label:enablecleanup'] = 'Aktivér oprydning ubrugte kuponer?';
$string['label:enablecleanup_help'] = 'Markér denne indstilling for automatisk at rense (fjerne) ubrugte kuponer';
$string['label:enableeditcohorts'] = 'Aktivér ændring af brugergruppe kuponer?';
$string['label:enableeditcohorts_help'] = 'Når aktiveret, brugergruppe kuponer, der har været ubrugt må redigeres. Det betyder brugergruppe referencer for disse kuponer kan ændres.<br/><strong>Vær opmærksom på, at dette er avanceret adfærd og kan føre til uventede bivirkninger, afhængigt af hvordan kuponer bruges.</strong>';
$string['label:enableeditcourses'] = 'Aktivér ændring af kursuskuponer?';
$string['label:enableeditcourses_help'] = 'Når det er aktiveret, kan kursuskuponer, der har været ubrugte, redigeres. Det betyder, at kursusreferencerne for disse kuponer kan ændres.<br/><strong>Vær opmærksom på, at dette er avanceret adfærd og kan føre til uventede bivirkninger, afhængigt af hvordan kuponer bruges.</strong>';
$string['label:enablemycouponsforru'] = 'Aktivér "mine kuponer"';
$string['label:enablemycouponsforru_help'] = 'Denne indstilling aktiverer / deaktiverer en tabel for anmodningsbrugere, hvor de kan se kuponerne langs
med deres status (brugt/ubrugt) og andre oplysninger';
$string['label:enablemyprogressforru'] = 'Aktivér "min fremgang"';
$string['label:enablemyprogressforru_help'] = 'Denne indstilling aktiverer / deaktiverer en statusrapport for anmodningsbrugere til kuponkoder
som ejes af dem.';
$string['label:enrolment_period'] = 'Indskrivningsperiode';
$string['label:enrolment_period_help'] = 'Periode (i dage) brugeren vil blive tilmeldt kurserne. Hvis den er indstillet til 0 ingen ende vil blive udstedt.';
$string['label:enrolment_perioddefault'] = 'Standard tilmeldingsperiode';
$string['label:enter_coupon_code'] = 'Indtast din kuponkode her';
$string['label:extendperiod'] = 'Forlængelse af indskrivningsperioden';
$string['label:extendperiod:desc'] = 'Indstil den valgfri forlængelsesperiode nedenfor. If <i>ikke</i> aktiveret eller indstillet til 0, tilmelding bliver til ubestemt tilmelding';
$string['label:extendusers:desc'] = 'Vælg en eller flere brugere nedenfor.<br/>
Du vil kun se brugere, der har <i>håndbog</i> tilmelding og har slutdato sat til deres tilmelding.';
$string['label:font'] = 'Skrifttype der skal bruges til PDF';
$string['label:font_help'] = 'Vælg den skrifttype der skal bruges ved generering af PDF\' en. I de fleste tilfælde er standardindstillingerne tilstrækkelige.<br/>
Hvis du har brug for særlig sprogstøtte (cyrillisk, arabisk, farsi osv.), kan du vælge en anden skrifttype.
';
$string['label:forceenableemailregistration'] = 'Tving aktivere selvregistrering via e-mail';
$string['label:forceenableemailregistration_help'] = 'Hvis aktiveret, vil dette tillade folk at registrere via e-mail-godkendelse, selvom dette er deaktiveret som selvregistreringsmetode.';
$string['label:courses_to_show_in_findcourses_dropdown'] = 'Kurser, der skal vises i rullelisten';
$string['label:courses_to_show_in_findcourses_dropdown_help'] = 'Angiv ID’erne på de kurser, der skal vises i rullelisten. Adskil flere ID’er med komma.<br><br>
<b>Eksempel:</b> 123,2,1,5,45';
$string['label:forcelogo'] = 'Tvangslogo';
$string['label:forcelogo_help'] = 'Vælg det logo, der vil blive tvunget på alle kuponer til denne bruger';
$string['label:forcerole'] = 'Tvungen rolle';
$string['label:forcerole_help'] = 'Vælg den rolle, der vil blive tvunget på alle kuponer for denne bruger';
$string['label:generate_pdfs'] = 'Generer separate PDF-filer';
$string['label:generate_pdfs_help'] = 'Du kan vælge her, hvis du vil modtage dine kuponer i enten en enkelt fil eller hver kupon i en separat PDF-fil.';
$string['label:generatecodesonly'] = 'Generer kun koder';
$string['label:generatecodesonly_help'] = 'Hvis du aktiverer denne indstilling, vil kun koder blive genereret.<br/>
Det betyder, at den komplette mailingmulighed og oprettelse af PDF-filer vil blive sprunget over!';
$string['label:groupingselectactiveonly'] = 'Kun aktive tilmeldinger?';
$string['label:groupingselectactiveonly_help'] = 'Hvis ikke markeret, vil alle kurser blive kontrolleret for tilmeldinger, herunder aktive.<br/>
Det betyder, at selv inaktive/udløbne tilmeldinger tæller med i de kurser, som brugeren indløser kuponen er tilmeldt.<br/>
Alle kurser den indløsende person kan vælge vil blive kompenseret for kurser, han eller hun er alreay indskrevet i';
$string['label:hidetabs'] = 'Faner der skal skjules';
$string['label:hidetabs_help'] = 'Vælg de faner, du ikke bruger, og ønsker at skjule fra grænsefladen.';
$string['label:image'] = 'Kupon baggrund';
$string['label:image_desc'] = 'Baggrund, der skal placeres i de genererede kuponer';
$string['label:info_coupon_cohort_courses'] = 'Information på siden: Kohortekurser';
$string['label:info_coupon_cohorts'] = 'Information på side: Vælg brugergrupper';
$string['label:info_coupon_confirm'] = 'Oplysninger på siden: Bekræft kupon';
$string['label:info_coupon_course'] = 'Information på side: Vælg kursus';
$string['label:info_coupon_course_groups'] = 'Information på siden: Vælg kursusgrupper';
$string['label:info_coupon_type'] = 'Oplysninger på siden: Vælg kupontype';
$string['label:info_desc'] = 'De oplysninger, der vises ovenfor formularen.';
$string['label:info_imageupload'] = 'Information på side: Upload billede';
$string['label:logo'] = 'Kupon logo/baggrund';
$string['label:mailusers'] = 'Send kuponer via e-mail til udvalgte kursusdeltagere.';
$string['label:max_coupons'] = 'Maksimum kuponer';
$string['label:max_coupons_desc'] = 'Antal kuponer, der kan oprettes på én gang.';
$string['label:no_courses_connected'] = 'Der er ingen kurser forbundet med denne brugergruppe.';
$string['label:no_groups_selected'] = 'Der er endnu ingen grupper tilknyttet disse kurser.';
$string['label:personalsendpdf'] = 'Send PDF med personlige kuponer?';
$string['label:personalsendpdf_help'] = 'Hvis aktiveret, vil dette omfatte PDF, når du sender kuponer til personlige modtagere.<br/>
Bemærk, at når dette er deaktiveret, e-mail til modtagere af personlige kuponer <i>bør</i> har et kuponkodefelt/skabelonvariabel.<br/>
Hvis denne skabelonvariabel mangler, og der ikke sendes nogen PDF, vil modtageren ikke vide, hvilken kuponkode der skal indtastes.
';
$string['label:redirect_url'] = 'Omdiriger URL';
$string['label:redirect_url_help'] = 'Destinationsbrugerne vil blive sendt til efter indtastning af deres kuponkode.';
$string['label:renderqrcode'] = 'Brug QR-kode?';
$string['label:renderqrcode_help'] = 'Aktivér eller deaktiver denne indstilling for at medtage QR-koder i den genererede PDF.';
$string['label:selected_cohort'] = 'Udvalgte brugergruppe(r)';
$string['label:selected_courses'] = 'Udvalgte kurser';
$string['label:selected_groups'] = 'Udvalgte gruppe(r)';
$string['label:seperatepersonalcoupontab'] = 'Tilføj separat personlig kuponfane?';
$string['label:seperatepersonalcoupontab_help'] = 'Hvis aktiveret, vil dette omfatte en ekstra fane, der er specifik for personlige kuponer.<br/>
Selvfølgelig vil standard brugte / ubrugte kuponfaner være tilgængelige uanset hvad og personlige kuponer <i>vil</i> altid være til rådighed på disse faner.<br/>
Derfor påvirker denne indstilling ikke de brugte / ubrugte kuponer faner.
';
$string['label:showform'] = 'Generator muligheder';
$string['label:type_cohorts'] = 'Indskrivning i brugergruppe(r)';
$string['label:type_course'] = 'Kursus tilmelding';
$string['label:type_coursegrouping'] = 'Kursusgruppering (vælg X ud af Y-kurser for at tilmelde dig)';
$string['label:use_alternative_email'] = 'Send til alternativ email';
$string['label:use_alternative_email_help'] = 'Når det er markeret, vil det som standard bruge den e-mail-adresse, der er angivet i feltet Alternativ e-mail.';
$string['label:useloginlayoutonsignup'] = 'Brug \'login\' sidelayout ved intern tilmelding?';
$string['label:useloginlayoutonsignup_help'] = 'Hvis aktiveret, vil dette bruge standard \'login\' sidelayout på den interne tilmeldingsside.<br/>
Det betyder, at tilmeldingssiden er frataget alle sidehoveder og sidefødder og kun indeholder selve tilmeldingsformularen.';
$string['label:users'] = 'Bruger(e)';
$string['label:wf2abortifanyenrolled'] = 'Workflow 2: Afbryd behandlingen, hvis ikke alle er tilmeldt?';
$string['label:wf2abortifanyenrolled_help'] = 'Når du bruger arbejdsproces 2, angiver denne indstilling, om vi afbryder processen (dermed ikke kræve kuponen)
Når brugeren er <i>ikke</i> tilmeldt alle kurser (kontrolleret) eller hvis vi opretter/opdaterer alle tilmeldinger.';
$string['landscape'] = 'Landskab';
$string['languageoptions'] = 'Tvangssprog';
$string['leftmargin'] = 'Venstre margen';
$string['leftmargin_help'] = 'Dette er venstre margen af PDF i mm.';
$string['letters'] = 'Små bogstaver';
$string['load'] = 'Indlæs';
$string['load_mailtemplate'] = 'Mail skabelon';
$string['load_mailtemplate_help'] = 'Vælg en mail- skabelon. Vær opmærksom på: dette vil opdatere siden for at indlæse indholdet af mail- skabelonen';
$string['loadtemplate'] = 'Indlæs skabelon';
$string['loadtemplatemsg'] = 'Er du sikker på at du vil indlæse denne skabelon? Dette vil fjerne alle eksisterende sider og elementer for dette certifikat.';
$string['logo:default'] = 'Standard logo';
$string['logo:none'] = 'Brug ikke et logo';
$string['logomanager:desc'] = 'Administrér de logoer, der kan bruges i kupon-PDF’erne.<br/>
Vær opmærksom på formatet på de billeder, du uploader.<br/>
Du <i>bør</i> kun bruge A4-billeder med 300 dpi (2480 × 3508 pixel).<br/>
<i>Alle</i> andre billedstørrelser kan give uventede resultater.
';
$string['mailtemplates'] = 'Administrer e-mail-skabeloner';
$string['mailtemplates:title'] = 'Administrer e-mail-skabeloner';
$string['managetemplates'] = 'Administrer skabeloner';
$string['managetemplatesdesc'] = 'Dette link vil tage dig til en ny skærm, hvor du vil være i stand til at administrere skabeloner, der bruges af skabelonaktiviteter i kurser.';
$string['massaction'] = 'Vælg massehandling';
$string['messageprovider:coupon_notification'] = 'Kuponer genereret anmeldelse';
$string['messageprovider:coupon_task_notification'] = 'Personlige kuponer sendt ud anmeldelse';
$string['missing_config_info'] = 'Sæt dine ekstra oplysninger her - til at blive sat op i den globale konfiguration af blokken.';
$string['modify'] = 'Redigér';
$string['name'] = 'Navn';
$string['nametoolong'] = 'Du har overskredet den maksimale tilladte længde for navnet';
$string['noimage'] = 'Intet billede';
$string['notemplates'] = 'Ingen skabeloner';
$string['notify:already_enrolled_in_course_list'] = 'Du er allerede indskrevet i kursus (r): {$a}';
$string['notify:already_enrolled_in_course_list_all_suspended'] = 'Du er allerede tilmeldt: {$a->suspendedcourses}. Alle disse tilmeldinger er suspenderet.';
$string['notify:already_enrolled_in_course_list_with_suspended'] = 'Du er allerede aktivt tilmeldt: {$a->activecourses}. Du har inaktive tilmeldinger i: {$a->suspendedcourses}';
$string['notify:already_enrolled_in_courses'] = 'Du er allerede tilmeldt';
$string['notify:now_enrolled_in_courses'] = 'Du er nu indskrevet i kursus (r): {$a}';
$string['numbersuffix_nd_as_in_second'] = 'nd';
$string['numbersuffix_rd_as_in_third'] = 'rd';
$string['numbersuffix_st_as_in_first'] = 'st';
$string['numcourses'] = 'Maks. antal kurser at vælge';
$string['numeric'] = 'Numre';
$string['options'] = 'Indstillinger';
$string['othersettings'] = 'Andre indstillinger';
$string['page'] = 'Side {$a}';
$string['page:generate_coupon.php:title'] = 'Generer kuponer';
$string['page:generate_coupon_step_five.php:title'] = 'Generer kuponer';
$string['page:generate_coupon_step_four.php:title'] = 'Generer kuponer';
$string['page:generate_coupon_step_three.php:title'] = 'Generer kuponer';
$string['page:generate_coupon_step_two.php:title'] = 'Generer kuponer';
$string['page:unused_coupons.php:title'] = 'Ubrugte kuponer';
$string['pdf-meta:keywords'] = 'Moodle Kupon';
$string['pdf-meta:subject'] = 'Moodle Kupon';
$string['pdf-meta:title'] = 'Moodle Kupon';
$string['pdf:titlename'] = 'Moodle Kupon';
$string['pdf_generated'] = 'Kuponerne er blevet vedhæftet denne e-mail i PDF-filer.<br /><br />';
$string['pdfmerge'] = 'PDF-udgang';
$string['pdfsettings'] = 'PDF-indstillinger';
$string['pluginname'] = 'Kupon';
$string['portrait'] = 'Portræt';
$string['posx'] = 'Position X';
$string['posx_help'] = 'Dette er den position i mm fra øverste venstre hjørne, du ønsker elementets referencepunkt at finde i x-retningen.';
$string['posy'] = 'Position Y';
$string['posy_help'] = 'Dette er den position i mm fra øverste venstre hjørne, du ønsker elementets referencepunkt at finde i y-retningen.';
$string['preview-pdf'] = 'Forhåndsvisning PDF';
$string['print'] = 'Udskriv';
$string['privacy:metadata:block_coupon'] = 'Kuponen blok gemmer kupon / kupon koder og links brugere, der har hævdet det';
$string['privacy:metadata:block_coupon:claimed'] = 'Om kuponen blev indløst';
$string['privacy:metadata:block_coupon:email_body'] = 'Indholdet af den e-mail, som en (personlig) kupon er sendt, hvis overhovedet';
$string['privacy:metadata:block_coupon:for_user_email'] = 'E-mail-adresse på den person, som en (personlig) kupon sendes til, hvis overhovedet';
$string['privacy:metadata:block_coupon:for_user_gender'] = 'Køn på den person, som en (personlig) kupon sendes til, hvis overhovedet';
$string['privacy:metadata:block_coupon:for_user_name'] = 'Navn på den person, som en (personlig) kupon er sendt til, hvis overhovedet';
$string['privacy:metadata:block_coupon:roleid'] = 'Rolle-id, der skal tildeles / af den tildelte kupon';
$string['privacy:metadata:block_coupon:submission_code'] = 'Kupon abonnementskode';
$string['privacy:metadata:block_coupon:timecreated'] = 'Tidspunkt for oprettelse af registret';
$string['privacy:metadata:block_coupon:timeexpired'] = 'Udløbsdato for kuponen';
$string['privacy:metadata:block_coupon:timemodified'] = 'Tidspunkt, hvor registreringen ændres';
$string['privacy:metadata:block_coupon:userid'] = 'Den primære databasenøgle for Moodle- brugeren';
$string['privacy:metadata:block_coupon_requests:clientref'] = 'Kundereference';
$string['privacy:metadata:block_coupon_requests:configuration'] = 'Specifik konfiguration';
$string['privacy:metadata:block_coupon_requests:denied'] = 'Om anmodningen blev afvist eller ej';
$string['privacy:metadata:block_coupon_requests:finalized'] = 'Hvorvidt anmodningen blev afsluttet';
$string['procid'] = 'Proces-ID';
$string['promo'] = 'Kupon plugin til Moodle';
$string['promodesc'] = 'Dette plugin er skrevet af Sebsoft Managed Hosting & Software Development
(<a href=\'http://www.sebsoft.nl/\' target=\'_new\'>http://sebsoft.nl</a>).<br /><br />
{$a}<br /><br />';
$string['rearrangeelements'] = 'Repositionselementer';
$string['rearrangeelementsheading'] = 'Træk og slip elementer for at ændre, hvor de er placeret på certifikatet.';
$string['recipient:gender'] = 'Køn';
$string['recipient:name'] = 'Modtagers navn';
$string['recipient:none'] = 'Ingen';
$string['recipient:selected:users'] = 'Udvalgte brugere';
$string['recipients'] = 'Modtagere';
$string['refpoint'] = 'Placering af referencepunkt';
$string['refpoint_help'] = 'Referencepunktet er placeringen af et element, hvorfra dets x- og y-koordinater bestemmes. Det er angivet med \'+\', der vises i midten eller hjørnerne af elementet.';
$string['remove-count'] = 'Dette vil fjerne <i>{$a}</i> kupon (er)';
$string['removecourse'] = 'Fjern kursus \'{$a}\' fra indstillinger';
$string['replacecohorts'] = 'Udskift brugergruppe(r)';
$string['replacecohorts:err:nocoupons'] = 'Ingen uafhentede brugergruppe type kuponer findes';
$string['replacecourses'] = 'Erstat bane(r)';
$string['replacecourses:err:nocoupons'] = 'Der findes ingen uafhentede kursustypekuponer';
$string['replacetemplate'] = 'Erstat';
$string['report:cohorts'] = 'Brugergruppe';
$string['report:coupon_code'] = 'Abonnementskode';
$string['report:dateformat'] = '%d-%m-%Y %H:%M:%S';
$string['report:dateformatymd'] = '%d-%m-%Y';
$string['report:download-excel'] = 'Download ubrugte kuponer';
$string['report:enrolperiod'] = 'Indskrivningsperiode';
$string['report:for_user_email'] = 'Planlagt til';
$string['report:for_user_name'] = 'Modtagers navn';
$string['report:heading:action'] = 'Handling(er)';
$string['report:heading:cohortname'] = 'brugergruppe(er)';
$string['report:heading:coupon'] = 'Kupon';
$string['report:heading:couponcode'] = 'Brugt kode';
$string['report:heading:coursename'] = 'Kursusnavn';
$string['report:heading:coursetype'] = 'Kursustype';
$string['report:heading:datecomplete'] = 'Dato afsluttet';
$string['report:heading:datestart'] = 'Startdato';
$string['report:heading:errormessage'] = 'Fejl';
$string['report:heading:errortype'] = 'Type';
$string['report:heading:grade'] = 'Karakter';
$string['report:heading:iserror'] = 'Er der en fejl?';
$string['report:heading:status'] = 'Status';
$string['report:heading:timecreated'] = 'Dato';
$string['report:heading:type'] = 'Type';
$string['report:heading:user'] = 'Bruger';
$string['report:immediately'] = 'Umiddelbart';
$string['report:issend'] = 'Er sendt';
$string['report:owner'] = 'Ejer';
$string['report:senddate'] = 'Send dato';
$string['report:status_completed'] = 'Kursus afsluttet';
$string['report:status_not_started'] = 'Kurset er ikke startet endnu';
$string['report:status_started'] = 'Kurset startede';
$string['report:timeexpired'] = 'Udløber';
$string['request:accept:content'] = '<p>Kæreste {$a->fullname}</p>,
<p>Du modtager denne besked, fordi dine ønskede kuponer er blevet genereret.<br/>
Kuponerne er tilgængelige for download på e-læringsmiljøet.<br /><br />
Klik på {$a->downloadlink} for at få dine kuponer</p>{$a->custommessage}
<p>Med venlig hilsen,<br /><br />
{$a->signoff}</p>';
$string['request:accept:custommessage'] = '<p>Følgende bemærkning er blevet tilføjet til dig: {$a}</p>';
$string['request:accept:heading'] = 'Accepter denne kuponanmodning';
$string['request:accept:subject'] = 'Kuponanmodning accepteret.';
$string['request:adduser:heading'] = 'Tilføj en bruger, der kan lave kuponanmodninger';
$string['request:adduser:info'] = 'Vælg en bruger, der vil få lov til at gøre kupon anmodninger nedenfor.<br/>
Du kan begynde at skrive i vælgeren nedenfor for at indsnævre din brugersøgning.<br/>
Når du har valgt brugeren, skal du klikke på næste og du vil blive omdirigeret til yderligere at konfigurere indstillingerne for denne bruger.
';
$string['request:coupons'] = 'Bestil kuponer';
$string['request:deny:heading'] = 'Afvis denne kuponanmodning';
$string['request:deny:subject'] = 'Kuponanmodning afvist.';
$string['request:info'] = 'Anmodning om {$a->amount} kuponer';
$string['request:message'] = 'Bruger besked';
$string['request:sendmessage'] = 'Informere brugeren?';
$string['requestusersettings'] = 'Anmod om brugerindstillinger';
$string['requestusersettings_desc'] = 'Dette afsnit har muligheder for at begrænse kuponanmodning brugere grænseflader.<br/>
Disse indstillinger er blevet specifikt indført for at begrænse, hvad anmodning brugere kan se.<br/>
For GDPR overholdelse kan du ønsker at deaktivere nogle af disse muligheder.';
$string['required:atleastonecohortorcourse'] = 'Vælg mindst ét kursus eller én brugergruppe.';
$string['requiredtimenotmet'] = 'Du skal bruge mindst {$a->requiredtime} minutter i kurset, før du kan få adgang til dette certifikat.';
$string['revert:confirm'] = 'Jeg forstår og ønsker at ændre ændringerne.';
$string['revert:mod'] = 'Dette er en enkelt vare tilbageførsel for post med ID {$a}.';
$string['revert:numfailed'] = '{$a} reversioner kunne ikke foretages (data afspejler ikke længere korrekt/nuværende tilstand eller kupon blev hævdet).';
$string['revert:numsuccess'] = '{$a} kuponer er blevet returneret.';
$string['revert:proc'] = 'Dette er en batch-reversion for poster med proces-ID {$a}.';
$string['revertcohortmod'] = 'Reverter kohortemodifikation(er).';
$string['revertcohortmod:descriptor'] = '<div class="alert alert-info">Du er ved at vende brugergruppeændringerne til {$a->numitems} kuponer.<br/>
{$a->extinfo}<br/>
Reversion vil betyde, at vi vil fortryde handlingen, hvor brugergruppe {$a->fromname} ({$a->fromidnumber}) blev opdateret til {$a->toname} ({$a->toidnumber}).<br/><br/>
Bemærk, at de(n) relevante ændringspost(er) vil blive fjernet som en del af processen.
</div>';
$string['revertcoursemod'] = 'Fortryd kursusændringer.';
$string['revertcoursemod:descriptor'] = '<div class="alert alert-info">Du er ved at vende kursændringerne til {$a->numitems} kuponer.<br/>
{$a->extinfo}<br/>
Reversion vil betyde, at vi vil fortryde handlingen, hvor kursus {$a->fromname} ({$a->fromidnumber}) blev opdateret til {$a->toname} ({$a->toidnumber}).<br/><br/>
Bemærk, at de(n) relevante ændringspost(er) vil blive fjernet som en del af processen.
</div>';
$string['revertmod'] = 'Forkast ændring af element.';
$string['revertproc'] = 'Tilbagekalde proces modifikation.';
$string['rightmargin'] = 'Højre margen';
$string['rightmargin_help'] = 'Dette er højre margen på PDF-filen i mm.';
$string['save'] = 'Gem';
$string['saveandclose'] = 'Gem og luk';
$string['saveandcontinue'] = 'Gem og fortsæt';
$string['savechangespreview'] = 'Gem ændringer og forhåndsvisning';
$string['savetemplate'] = 'Gem skabelon';
$string['searchcohorts:desc'] = 'brugergrupper vil blive søgt af følgende felter:<ul><li>Navn</li><li>ID-nummer</li><li>Varebeskrivelse</li></ul>';
$string['searchcourses:desc'] = 'Kurser vil blive søgt af følgende felter:<ul><li>Kort navn</li><li>Fulde navn</li><li>ID-nummer</li></ul>';
$string['select:logo'] = 'Vælg skabelonlogo';
$string['select:logo:desc'] = 'Vælg et skabelonlogo.<br/>Dette vil kun blive brugt, når en PDF vil blive genereret for kuponer.';
$string['select:logo_help'] = 'Vælg et skabelonlogo.<br/>Dette vil kun blive brugt, når en PDF vil blive genereret for kuponer.';
$string['separatepdfs'] = 'Generer separate PDF-filer';
$string['setprotection'] = 'Sæt beskyttelse';
$string['setprotection_help'] = 'Vælg de handlinger, du vil forhindre brugere i at udføre på dette certifikat.';
$string['showform-amount'] = 'Jeg ønsker at oprette en vilkårlig mængde kuponer';
$string['showform-csv'] = 'Jeg vil oprette kuponer ved hjælp af en CSV med modtagere';
$string['showform-manual'] = 'Jeg vil manuelt konfigurere modtagerne';
$string['showposxy'] = 'Vis position X og Y';
$string['showposxy_desc'] = 'Dette vil vise X- og Y-positionen, når et element redigeres, hvilket giver brugeren mulighed for nøjagtigt at angive placeringen.

Dette er ikke nødvendigt, hvis du kun planlægger at bruge træk og slip-grænsefladen til dette formål.';
$string['signup:login'] = 'Jeg har allerede en konto og ønsker at logge ind';
$string['signup:success'] = 'Du har tilmeldt dig og vil nu blive omdirigeret til login-siden.<br/>
Venligst valider, at du faktisk har fået adgang til kurset efter at have logget ind.';
$string['sourcecohort'] = 'Fra brugergruppe';
$string['sourcecourse'] = 'Fra kursus';
$string['sourceitem'] = 'Fra punkt';
$string['str:coursegroupings:add'] = 'Tilføj kursusgruppering';
$string['str:inputhelp'] = 'Indtast din kuponkode i feltet nedenfor for at få adgang til dine kurser.';
$string['str:mandatory'] = 'Obligatorisk';
$string['str:optional'] = 'Valgfrit';
$string['str:request:add'] = 'Bestil kuponer';
$string['str:request:adduser'] = 'Tilføj bruger';
$string['str:request:cohortcoupons'] = 'Anmod brugergruppe kuponer';
$string['str:request:coursecoupons'] = 'Bestil kursuskuponer';
$string['str:request:details'] = 'Mine anmodningsoplysninger';
$string['str:signuphelp'] = 'Brug linket nedenfor til at oprette en ny konto <i>med</i> en kuponkode, hvis du har modtaget en, men ikke har nogen aktiv konto endnu';
$string['success:coupon_used'] = 'Kuponen er indløst. Du har nu adgang til kurserne.';
$string['success:template:delete'] = 'Skabelon slettet';
$string['success:template:duplicate'] = 'Skabelon duplikeret';
$string['success:uploadimage'] = 'Dit nye kuponbillede er blevet uploadet.';
$string['systemimage'] = 'Webstedets billede: {$a}';
$string['tab:apidocs'] = 'API-dokumentation';
$string['tab:cleaner'] = 'Oprydning';
$string['tab:cpmycoupons'] = 'Mine kuponer';
$string['tab:downloadbatchlist'] = 'Batcharkiver';
$string['tab:errors'] = 'Fejlrapporter';
$string['tab:listrequests'] = 'Mine anmodninger';
$string['tab:maillog'] = 'E-mail-log';
$string['tab:personalcoupons'] = 'Personlige kuponer';
$string['tab:report'] = 'Statusrapport';
$string['tab:requests'] = 'Kupon anmodninger';
$string['tab:requestusers'] = 'Kuponanmodning brugere';
$string['tab:unused'] = 'Ubrugte kuponer';
$string['tab:used'] = 'Brugte kuponer';
$string['tab:wzcoupongroupings'] = 'Administrer kursusgrupperinger';
$string['tab:wzcouponimage'] = 'Skabelonbillede';
$string['tab:wzcoupons'] = 'Generer kupon (er)';
$string['targetcohort'] = 'Til brugergruppe';
$string['targetcourse'] = 'Til kurset';
$string['targetitem'] = 'Til punkt';
$string['task:cleanup'] = 'Rydde op ubrugte gamle kuponer';
$string['task:sendcoupons'] = 'Send planlagte kuponer';
$string['task:unenrolcohorts'] = 'Fjern udløbne kuponindskrivninger fra brugergrupper';
$string['tasksettings'] = 'Opgaveindstillinger';
$string['tasksettings_desc'] = '';
$string['template'] = 'Skabelon';
$string['templatename'] = 'Skabelonnavn';
$string['templatenameexists'] = 'Dette skabelonnavn er i brug, vælg venligst et andet.';
$string['templates'] = 'Skabeloner';
$string['templatesettings'] = 'Skabelonindstillinger';
$string['text'] = 'Tekst';
$string['text_help'] = 'Dette er den tekst, der vil blive vist på PDF-filen.';
$string['textsettings'] = 'Tekstindstillinger';
$string['textsettings_desc'] = 'Her kan du konfigurere brugerdefinerede tekster, der skal vises af forskellige guiden skærme til kupongeneratoren';
$string['th:action'] = 'Handling(er)';
$string['th:batchid'] = 'Parti';
$string['th:handedoutto'] = 'Udleveret til';
$string['edithandoutlastchanged'] = 'Rediger modtager — Senest ændret: {$a}';
$string['th:handedouttolastmodified'] = 'Modtager senest ændret';
$string['privacy:metadata:block_coupon:handedoutto'] = 'Den modtager, som kuponens ejer har angivet ved udleveringen.';
$string['th:claimedon'] = 'Indløst den';
$string['th:cohorts'] = 'Brugergruppe';
$string['th:course'] = 'Kursus';
$string['th:enrolperiod'] = 'Tilmeldingsperiode';
$string['th:for_user_email'] = 'Planlagt til';
$string['th:fullname'] = 'Fuldt navn';
$string['th:groups'] = 'Gruppe(r)';
$string['th:immediately'] = 'Umiddelbart';
$string['th:issend'] = 'Sendt?';
$string['th:owner'] = 'Ejer';
$string['th:roleid'] = 'Rolle';
$string['th:senddate'] = 'Send dato';
$string['th:submission_code'] = 'Abonnementskode';
$string['th:tid'] = 'Tids-ID';
$string['th:timecreated'] = 'Oprettet den';
$string['th:usedby'] = 'Påberåbt af';
$string['timeafter'] = 'Oprettet efter';
$string['timebefore'] = 'Oprettet før';
$string['topcenter'] = 'Midten';
$string['topleft'] = 'Øverst til venstre';
$string['topright'] = 'Øverst til højre';
$string['type'] = 'Type';
$string['unlimited_access'] = 'Ubegrænset';
$string['uploadimage'] = 'Upload billede';
$string['uploadimagedesc'] = 'Dette link vil tage dig til en ny skærm, hvor du vil være i stand til at uploade billeder.
Denne metode vil være tilgængelig på hele dit websted for alle brugere, der er i stand til at oprette et certifikat.';
$string['url:api_docs'] = 'API Dokumentation';
$string['url:couponsignup'] = 'Tilmeld dig med en kuponkode';
$string['url:generate_coupons'] = 'Generer kupon';
$string['url:input_coupon'] = 'Input Kupon';
$string['url:managelogos'] = 'Administrer kuponbilleder';
$string['url:uploadimage'] = 'Skift kuponbillede';
$string['url:view_reports'] = 'Vis rapporter';
$string['url:view_unused_coupons'] = 'Se ubrugte kuponer';
$string['userconfig:allowselectenrolperiod'] = 'Tillad valg af tilmeldingsperiode';
$string['userconfig:allowselectlogo'] = 'Tillad valg af kuponlogo';
$string['userconfig:allowselectqr'] = 'Tillad valg af QR-kode inklusion';
$string['userconfig:allowselectrole'] = 'Tillad udvælgelse af rolle';
$string['userconfig:allowselectseperatepdf'] = 'Tillad valg af evne til at generere separate PDF-filer';
$string['userconfig:default'] = 'Standardindstilling';
$string['userconfig:renderqrcode:default'] = 'Aktivér inddragelse af QR-kode som standard';
$string['userconfig:seperatepdf:default'] = 'Aktivér generering af separate PDF-filer som standard';
$string['userdateformat'] = 'Brugerdatoformat';
$string['userlanguage'] = 'Brug brugerindstillinger';
$string['userlanguage_help'] = 'Du kan tvinge skabelonens sprog til at tilsidesætte brugerens sprogindstillinger.';
$string['usetype'] = 'PDF- metode';
$string['view:api:heading'] = 'Kupon API';
$string['view:api:title'] = 'Kupon API';
$string['view:api_docs:heading'] = 'Dokumentation til kupon-API’et';
$string['view:api_docs:title'] = 'Dokumentation til kupon-API’et';
$string['view:cleanup:heading'] = 'Rene kuponer';
$string['view:cleanup:title'] = 'Rene kuponer';
$string['view:coursegroupings:admin:heading'] = 'Administrer kursusgrupperinger';
$string['view:coursegroupings:admin:title'] = 'Kursusgrupperinger';
$string['view:download:heading'] = 'Download dine kuponer';
$string['view:download:title'] = 'Hent kuponer';
$string['view:downloadbatches:title'] = 'Hentbare batcharkiver';
$string['view:errorreport:heading'] = 'Rapport - Kuponfejl';
$string['view:errorreport:title'] = 'Rapport - Kuponfejl';
$string['view:extendenrolment:heading'] = 'Kupon: tilmelding udvidelser';
$string['view:extendenrolment:title'] = 'Kupon: tilmelding udvidelser';
$string['view:extendenrolment_step1:heading'] = 'Udvid tilmeldinger: vælg kursus(r)';
$string['view:extendenrolment_step1:title'] = 'Udvid tilmeldinger: vælg kursus(r)';
$string['view:extendenrolment_step2:heading'] = 'Udvid tilmeldinger: vælg brugere';
$string['view:extendenrolment_step2:title'] = 'Udvid tilmeldinger: vælg brugere';
$string['view:extendenrolment_step3:heading'] = 'Forlæng tilmeldinger: bekræft';
$string['view:extendenrolment_step3:title'] = 'Forlæng tilmeldinger: bekræft';
$string['view:generate_coupon:heading'] = 'Generer kupon';
$string['view:generate_coupon:title'] = 'Generer kupon';
$string['view:generator:cohort:heading'] = 'Generer brugergruppe kupon(er)';
$string['view:generator:cohort:title'] = 'Generer brugergruppe kupon(er)';
$string['view:generator:course:heading'] = 'Generer kursus kupon (er)';
$string['view:generator:course:title'] = 'Generer kursus kupon (er)';
$string['view:generator:coursegroupings:heading'] = 'Generer kuponer for kursusgruppering(er)';
$string['view:generator:coursegroupings:title'] = 'coursegrouping kupongenerator';
$string['view:index.php:title'] = 'Kupongenerator';
$string['view:input_coupon:heading'] = 'Indtast kuponkode';
$string['view:input_coupon:title'] = 'Indtast kuponkode';
$string['view:mailtemplates'] = 'E-mail skabeloner';
$string['view:reports-editlog:heading'] = 'Redigér log';
$string['view:reports-editlog:title'] = 'Redigér log';
$string['view:reports-maillog:heading'] = 'E-mail-log';
$string['view:reports-maillog:title'] = 'E-mail-log';
$string['view:reports-personal:heading'] = 'Rapport - Personlige kuponer';
$string['view:reports-personal:title'] = 'Rapport - Personlige kuponer';
$string['view:reports-unused:heading'] = 'Rapport - Ubrugte kuponer';
$string['view:reports-unused:title'] = 'Rapport - Ubrugte kuponer';
$string['view:reports-used:heading'] = 'Rapport - Brugte kuponer';
$string['view:reports-used:title'] = 'Rapport - Brugte kuponer';
$string['view:reports:heading'] = 'Rapport – fremdrift for kuponer';
$string['view:reports:title'] = 'Rapport – fremdrift for kuponer';
$string['view:request:heading'] = 'Bestil kuponer';
$string['view:request:title'] = 'Bestil kuponer';
$string['view:requests:admin:heading'] = 'Kupon anmodning administration';
$string['view:requests:admin:title'] = 'Kupon anmodning administration';
$string['view:selectcourses:heading'] = 'Vælg kursus(r) for at tilmelde dig';
$string['view:selectcourses:title'] = 'Vælg kursus(er)';
$string['view:uploadimage:heading'] = 'Upload en ny kupon baggrund';
$string['view:uploadimage:title'] = 'Upload kupon baggrund';
$string['view:userrequest:heading'] = 'Mine kuponanmodninger';
$string['view:userrequest:title'] = 'Mine kuponanmodninger';
$string['width'] = 'Bredde';
$string['width_help'] = 'Dette er PDF’ens bredde i mm. A4 er 210 mm bredt, og det amerikanske Letter-format er 216 mm bredt.';
$string['with-names'] = 'Med følgende navne eller identifikatorer';
$string['withselectedcoupons'] = 'Med udvalgte kuponer';
