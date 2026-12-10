<?php
// SPDX-License-Identifier: GPL-3.0-or-later

$string['action:coupon:delete'] = 'Slett kupong';
$string['action:coupon:delete:confirm'] = 'Er du sikker på at du vil slette denne kupongen? Dette kan ikke angres!';
$string['action:coursegrouping:delete'] = 'Slett gruppering';
$string['action:coursegrouping:details'] = 'Vis grupperingsdetaljer';
$string['action:coursegrouping:edit'] = 'Rediger gruppering';
$string['action:error:delete'] = 'Slett feil';
$string['addcohortstoexisting'] = 'Legg kohorter til kupongen? Hvis ukontrollert, er gamle kohorter unlinked først.';
$string['addcoursestoexisting'] = 'Legg til emner i kupongen? Hvis det ikke er merket av, fjernes gamle emner først.';
$string['addelement'] = 'Legg til element';
$string['addpage'] = 'Legg til side';
$string['affecteditems'] = 'Antall berørte';
$string['aligncenter'] = 'Sentrert';
$string['alignleft'] = 'Venstre justering';
$string['alignment'] = 'Justering';
$string['alignment_help'] = 'Denne egenskapen angir den horisontale justeringa av elementet. Noen elementer støtter kanskje ikke dette, mens andres oppførsel kan variere.';
$string['alignright'] = 'Høyre justering';
$string['alphachannel'] = 'Alfakanal';
$string['alphachannel_help'] = 'Denne verdien bestemmer hvor gjennomsiktig bildet er. Du kan sette alfakanalen fra 0 (helt gjennomsiktig) til 1 (helt ugjennomsiktig).';
$string['and'] = 'og';
$string['batchidselect'] = 'Parti-ID';
$string['mybatchidselect'] = 'Min parti-ID';
$string['blockname'] = 'Kupong';
$string['button:continue'] = 'Fortsett';
$string['button:next'] = 'Neste';
$string['button:save'] = 'Generer kuponger';
$string['button:submit_coupon_code'] = 'Løs inn kupong';
$string['capitals'] = 'Store bokstaver/bokstaver';
$string['choose:courses:explain'] = 'Velg kurset (e) du ønsker å melde deg på nedenfor.<br/>
Denne kupongen lar deg velge {$a->maxamount} kurs.';
$string['claimee'] = 'Brukeren som løste inn kupongen';
$string['claimworkflow1_help'] = '1: original arbeidsflyt: kuponger er alltid hevdet eller avvist. I tilfelle et krav, kupongkoden vil bli gjort utilgjengelig.';
$string['claimworkflow2_help'] = '2: utvidet arbeidsflyt: kuponger er noen ganger hevdet. I tilfelle en bruker prøver å kreve et kurs kupong med ett eller flere kurs, og brukeren er allerede registrert i alle koblede kurs,
kravet vil ikke bli fullført, og kupongkoden vil forbli brukbar.';
$string['claimworkflow:1'] = 'Standard (opprinnelig)';
$string['claimworkflow:2'] = 'Utvidet (kupongkoder kan bli tilgjengelige igjen)';
$string['cleanup:confirm:confirmmessage'] = 'Ja, jeg vil slette kupongene med disse alternativene';
$string['cleanup:confirm:header'] = 'Vennligst bekreft følgende oppryddingsalternativer';
$string['clientref'] = 'Kundereferanse';
$string['request:batchname'] = 'Partinavn';
$string['request:batchname:invalid'] = 'Partinavn kan ikke inneholde skråstreker (/), omvendte skråstreker (\\) eller kontrolltegn.';
$string['request:batchname:toolong'] = 'Partinavn kan ha maksimalt {$a} tegn.';
$string['request:batchname:plaintext'] = 'Skriv inn partinavnet som ren tekst.';
$string['request:accept:batchname'] = 'Forespørselen er godkjent. Endelig parti-ID: {$a}';
$string['request:accept:deliveryfailed'] = 'Kupongene i parti {$a} kunne ikke sendes på e-post. Du kan prøve igjen under Mislykkede leveringer.';
$string['request:delivery:busy'] = 'Forespørselen behandles allerede. Prøv igjen etter at siden er oppdatert.';
$string['request:delivery:failedlist'] = 'Mislykkede leveringer';
$string['request:delivery:notpending'] = 'Det er ingen levering å prøve på nytt for denne forespørselen.';
$string['request:delivery:resend'] = 'Send kupongene på nytt';
$string['request:delivery:resent'] = 'Kupongene er sendt. Endelig parti-ID: {$a}';
$string['request:delivery:unavailable'] = 'Kupongene kan ikke sendes på nytt fordi det opprinnelige partiet eller mottakeren ikke lenger er tilgjengelig.';
$string['privacy:metadata:block_coupon_requests:deliverydata'] = 'Opprinnelige kupong-ID-er og godkjenningsmeldingen som lagres til leveringen lykkes';
$string['privacy:metadata:block_coupon_requests:batchname'] = 'Partinavnet som ble oppgitt av den som sendte forespørselen';
$string['privacy:metadata:block_coupon:batchid'] = 'Kupongens endelige parti-ID';
$string['th:displaybatchname'] = 'Partinavn';
$string['close'] = 'Lukk';
$string['cohort'] = 'kohort';
$string['cohortcouponsettings'] = 'Innstillinger for kohortkuponger';
$string['cohortcouponsettings_help'] = 'Denne delen er for innstillinger spesielt relatert til kohortkuponger';
$string['combinedpdf'] = 'Generer enkelt PDF';
$string['confirm:cohortinfo'] = 'Kohortinformasjon';
$string['confirm:coursegroupinginfo'] = 'Kursgruppering info';
$string['confirm:courseinfo'] = 'Kursinfo';
$string['confirm_coupons_sent_body'] = '
Hei,<br /><br />

Alle kupongene du opprettet {$a->timecreated}, er sendt.<br /><br />

Med vennlig hilsen<br /><br />

Moodle-administratoren';
$string['confirm_coupons_sent_subject'] = 'Alle kuponger er sendt';
$string['copy'] = 'Kopier';
$string['coupon:addinstance'] = 'Legg til en ny kupongblokk';
$string['coupon:administration'] = 'Administrer kupongblokken';
$string['coupon:claim:wronguser'] = 'Denne personlige kupongen er <i>ikke</i> ment for deg.';
$string['coupon:cleanup:heading'] = 'Rene kuponger';
$string['coupon:cleanup:info'] = 'Bruk dette skjemaet til å velge hvilke kuponger som skal slettes fra systemet.<br/>
<b>Advarsel:</b> Dette vil <i>slette</i> kuponger fra systemet. Når oppryddingen er ferdig, kan de ikke gjenopprettes.';
$string['coupon:coursegrouping:heading'] = 'Konfigurer emnegruppering';
$string['coupon:deleted'] = 'Kupongen er slettet';
$string['coupon:expirationmethod'] = 'Utløpsmetode';
$string['coupon:expirationmethod_help'] = 'Utløpsmetoden angir hvordan man anvender utløp for de genererte kuponger.<br/>
Følgende alternativer er tilgjengelige:<ul>
<li>Ingen: kupongene utløper ikke</li>
<li>Dato: Angi utløpsdato</li>
<li>Varighet: Kuponger utløper etter den angitte tiden (i forhold til opprettelsesdatoen)</li>
</ul>
Vær oppmerksom på at utløpte kuponger vil bli fjernet automatisk når utløpsdatoen har passert.
Ingen historikk eller arkivering vil bli gjort (med andre ord: fullstendig sletting uten mulighet til å få de fjernede oppføringene gjenopprettet).
';
$string['coupon:expiresat'] = 'Kuponger utløper kl.';
$string['coupon:expiresin'] = 'Kuponger utløper etter';
$string['coupon:extendenrol'] = 'Påmelding forlengelse kuponger';
$string['coupon:extendenrolments'] = 'Generer kuponger for å utvide kursregistreringer';
$string['coupon:extenrol:summary'] = 'Kupongtype: {$a->coupontype}<br/>
Antall kuponger å generere: {$a->amount}<br/>
Bakgrunn brukes til å generere kupong (er): {$a->logo}<br/>
Kuponger generert av: {$a->owner}<br/>
Valgte kurs: {$a->courses}<br/>
Utvidelsesperiode: {$a->duration}<br/>
Send kupong(er) den: {$a->senddate}<br/>
Send kuponger til: {$a->recipient}<br/><br/>
E-postadresse: {$a->emailbody}<br/>
';
$string['coupon:generatecoupons'] = 'Generer en ny kupong';
$string['coupon:generator:processing'] = 'Genererer kuponger. Vennligst stå ved, denne siden oppdateres automatisk.';
$string['coupon:inputcoupons'] = 'Bruk en kupong for å abonnere';
$string['coupon:myaddinstance'] = 'Legg til en ny kupongblokk på My Moodle-siden';
$string['coupon:send:fail'] = 'Sending av e-post mislyktes! Grunn: {$a}';
$string['coupon:senddate:instant'] = 'Umiddelbart';
$string['coupon:timeframe'] = 'Type';
$string['coupon:type'] = 'Type';
$string['coupon:type:all'] = 'Alle';
$string['coupon:type:cohort'] = 'Innmelding i kohort';
$string['coupon:type:course'] = 'Kurspåmelding';
$string['coupon:type:coursegrouping'] = 'Påmelding til kursgruppering';
$string['coupon:type:enrolext'] = 'Forlengelse av påmelding';
$string['coupon:used'] = 'Fjerning';
$string['coupon:used:all'] = 'Alle kuponger';
$string['coupon:used:no'] = 'Ubrukte kuponger';
$string['coupon:used:yes'] = 'Kun brukte kuponger';
$string['coupon:user:heading'] = 'Brukerkonfigurasjon for {$a->firstname} {$a->lastname}';
$string['coupon:user:info'] = 'Bruk skjemaet nedenfor for å konfigurere alternativene og tilgjengelige emner denne bruken kan be om kuponger for';
$string['coupon:viewallreports'] = 'Se kupongrapporter (for alle kuponger)';
$string['coupon:viewreports'] = 'Vis kupongrapporter for mine kuponger';
$string['coupon_mail_content'] = '<p>Hei {$a->fullname},</p>
<p>Du får denne meldingen fordi det er generert nye kuponger.<br/>
Du kan laste ned kupongene fra læringsplattformen.<br /><br />
Klikk på {$a->downloadlink} for å hente kupongene dine.</p>
<p>Med vennlig hilsen<br /><br />
{$a->signoff}</p>';
$string['coupon_mail_csv_content'] = '
Kjære ##to_gender## ##to_name##,<br /><br />

Du har nylig blitt påmeldt til vår opplæring ##course_fullnames##.
I løpet av kurset har du tilgang til vår Online Learning Environment: ##site_name##.<br /><br />

I dette miljøet, bortsett fra kursmateriell, vil du ha mulighet til å samarbeide med medstudenter.
Kurset vil starte med en rekke forberedelsesoppgaver, vi ber om å ta en titt på dem
senest 3 (arbeids)dager før kurset starter.
Både du og læreren kan da på en anstendig måte forberede kurset.<br /><br />

Alle kursmateriell vil være tilgjengelig for deg, senest 4 dager før kurset starter.
Det kan alltid skje at læreren ber om ekstra materiale som skal legges til på et senere tidspunkt, for eksempel
etter en fysisk økt. Hvis dette skjer, vil du være abe å se dette i læringsmiljøet
Under møtene vil du ikke motta noe trykt undervisningsmateriell, vi anbefaler deg å ta med en bærbar PC og / eller nettbrett.<br /><br />

Kupongkoden du trenger for å registrere deg er: ##submission_code##<br/><br/>

Denne kupongen er personlig og unik, og gir tilgang til de riktige kursene for din utdanning.
Vennligst les instruksjonene på kupongen nøye.<br /><br />

Hvis du har spørsmål om å opprette en konto eller finne andre problemer, kan du kontakte helpdesk.
Informasjon kan finnes på Læringsmiljø.
Når ingen er tilgjengelig for å svare på spørsmålet ditt, vennligst legg igjen navn, e-postadresse og telefonnummer, og vi vil komme tilbake til deg som
så snart som mulig.<br /><br />

Vi ønsker deg lykke til på kurset.<br /><br />

Med vennlig hilsen,<br /><br />

##site_name##';
$string['coupon_mail_csv_content_cohorts'] = '
Kjære ##to_gender## ##to_name##,<br /><br />

Du har nylig blitt meldt på kurset vårt **SETT INN KURSNAVN HER**.
I løpet av kurset har du tilgang til vår Online Learning Environment: ##site_name##.<br /><br />

I dette miljøet, bortsett fra kursmateriell, vil du ha mulighet til å samarbeide med medstudenter.
Kurset vil starte med en rekke forberedelsesoppgaver, vi ber om å ta en titt på dem
senest 3 (arbeids)dager før kurset starter.
Både du og læreren kan da på en anstendig måte forberede kurset.<br /><br />

Alle kursmateriell vil være tilgjengelig for deg, senest 4 dager før kurset starter.
Det kan alltid skje at læreren ber om ekstra materiale som skal legges til på et senere tidspunkt, for eksempel
etter en fysisk økt. Hvis dette skjer, vil du være abe å se dette i læringsmiljøet
Under møtene vil du ikke motta noe trykt undervisningsmateriell, vi anbefaler deg å ta med en bærbar PC og / eller nettbrett.<br /><br />

Kupongkoden du trenger for å registrere deg er: ##submission_code##<br/><br/>

Denne kupongen er personlig og unik, og gir tilgang til de riktige kursene for din utdanning.
Vennligst les instruksjonene på kupongen nøye.<br /><br />

Hvis du har spørsmål om å opprette en konto eller finne andre problemer, kan du kontakte helpdesk.
Informasjon kan finnes i vårt læringsmiljø.
Når ingen er tilgjengelig for å svare på spørsmålet ditt, vennligst legg igjen navn, e-postadresse og telefonnummer, og vi vil komme tilbake til deg som
så snart som mulig.<br /><br />

Vi ønsker deg lykke til på kurset.<br /><br />

Med vennlig hilsen,<br /><br />

##site_name##';
$string['coupon_mail_extend_content'] = 'Kjære ##to_gender## ##to_name##,<br /><br />

Du har blitt innmeldt til vår opplæring ##course_fullnames## og har fått innvilget og forlenget.
Du har allerede tilgang til vårt online læringsmiljø: ##site_name##.<br /><br />
Forlengelsen er ##extensionperiod##.<br /><br />

Du finner kupongen for å utvide tilgangen til kurset vedlagt. Denne kupongen er personlig og unik, og utvider tilgangen til de aktuelle kursene for utdanningen din.
Vennligst les instruksjonene på kupongen nøye.<br /><br />

Hvis du har spørsmål om problemer, kan du kontakte helpdesk.
Informasjon kan finnes i vårt læringsmiljø.
Når ingen er tilgjengelig for å svare på spørsmålet ditt, vennligst legg igjen navn, e-postadresse og telefonnummer, og vi vil komme tilbake til deg som
så snart som mulig.<br /><br />

Med vennlig hilsen,<br /><br />

##site_name##';
$string['coupon_mail_subject'] = 'Moodle-kupong generert';
$string['coupon_notification_content'] = '<p>Kupongen (e) du ba om har blitt generert<br/>
Du bør ha mottatt en e-post som inneholder lenken for å laste ned de genererte kupongene.<br/>
Du kan også velge å laste ned kupongene dine direkte ved å klikke på {$a->downloadlink}</p>
';
$string['coupon_notification_subject'] = 'Kuponger generert!';
$string['coupon_recipients_desc'] = 'Den opplastede CSV-filen må inneholde kolonnene E-mail, Gender, Name, i valgfri rekkefølge.<br/>
Det opprettes en kupong for hver person i filen, og kupongen sendes til personen på e-post.<br/>
Kupongene opprettes av en bakgrunnsoppgave, så det skjer <i>ikke</i> umiddelbart.
Det kan ta tid å opprette kupongene, særlig hvis filen inneholder mange brukere.';
$string['coupons:cleaned'] = 'Totalt {$a} kuponger har blitt renset / fjernet';
$string['coupons:deleted:partial'] = '{$a->r} av {$a->n} kuponger ble ikke fjernet på grunn av at de var knyttet til en person.';
$string['coupons:deleted:success'] = 'Kuponger vellykket fjernet';
$string['coupons_generated'] = '<p>Din(e) kupong(er) har blitt generert.<br/>
Du bør ha mottatt en e-post som inneholder lenken for å laste ned de genererte kupongene.<br/>
Du kan også velge å laste ned kupongene dine direkte ved å klikke på {$a}.</p>';
$string['coupons_generated_codes_only'] = '<p>Din(e) kupongkode(r) er generert.<br/>
Fordi du har valgt å bare generere kodene, vil du ikke motta en e-post<br/>
Du kan bruke oversikten for (u)brukte kuponger med et bestemt filter på batch-ID for å laste ned en oversikt over de genererte kodene.</p>';
$string['coupons_ready_to_send'] = 'Din(e) kupong(er) har blitt generert og vil bli sendt på den angitte datoen.<br />
 Du vil motta en bekreftelse på e-post når alle kupongene er sendt.';
$string['coupons_sent'] = 'Kupongen(e) har blitt generert. Innen flere minutter vil du motta en e-post med kupongene i vedleggene.';
$string['course'] = 'Kurs';
$string['coursecouponsettings'] = 'Innstillinger for kurskupong';
$string['coursecouponsettings_help'] = 'Denne delen er for innstillinger spesielt relatert til kurskuponger';
$string['coursegrouping'] = 'Kursgruppering';
$string['coursegrouping-details'] = 'Kursgrupperingsdetaljer';
$string['courseimage'] = 'Kursbilde: {$a}';
$string['coursenaming'] = 'Kursnavn';
$string['coursenaming_help'] = 'Denne innstillingen angir om vi bruker emnet kortnavn eller fullnavn';
$string['crcohorts'] = 'Valgbare kohorter';
$string['crcohorts_help'] = 'Velg kohortene her som en forespørselsbruker kan be om kuponger for.<br/>
Vær oppmerksom på hva som er konfigurert her! Sette kohorter betyr at forespørselen brukeren kan be om kohort kuponger som skal genereres.<br/>
';
$string['createtemplate'] = 'Lag mal';
$string['currentdate'] = 'Nåværende dato';
$string['dateformat'] = 'Datoformat';
$string['dateformat_help'] = 'Dette er formatet for datoen som skal vises';
$string['dateitem'] = 'Datoelement';
$string['dateitem_help'] = 'Dette vil være datoen som skrives ut på malen';
$string['days_access'] = '{$a} dagen';
$string['default-coupon-page-template-botleft'] = '<ol>
<li>Opprett en konto på {site_url}</li>
<li>Du får en e-post med en bekreftelseslenke. Klikk på lenken for å aktivere kontoen din.</li>
<li>Skriv inn kupongkoden din i kupongblokken i Moodle.</li>
<li>Lykke til med kurset!</li>
</ol>';
$string['default-coupon-page-template-botright'] = '<ol>
<li>Logg inn på {site_url}</li>
<li>Skriv inn kupongkoden din i kupongblokken i Moodle.</li>
<li>Lykke til med kurset!</li>
</ol>';
$string['default-coupon-page-template-main'] = 'Med denne kupongen kan du aktivere tilgang til følgende læringsmoduler:<br/>
{courses} ({role})<br/><br/>
Du har tilgang til modulen i {accesstime}.<br/><br/>
Bruk denne kupongkoden for å aktivere tilgangen:<br/>
{coupon_code}';
$string['delete:coursegrouping:confirmmessage'] = 'Jeg vil slette denne emnegrupperingen';
$string['delete:coursegrouping:header'] = 'Bekreft sletting av kursgruppering';
$string['delete:coursegrouping:successmsg'] = 'Kursgruppering slettet';
$string['delete:request:confirmmessage'] = 'Jeg vil slette denne forespørselen';
$string['delete:request:description'] = 'todo: bør være renderable/template based';
$string['delete:request:header'] = 'Slett kupongforespørsel';
$string['delete:request:title'] = 'Slett kupongforespørsel';
$string['delete:requestuser:confirmmessage'] = 'Ja, jeg vil slette denne brukeren';
$string['delete:requestuser:description'] = 'Dette vil slette muligheten til å be om kuponger for brukeren <b>{$a->firstname} {$a->lastname}</b>.<br/>
Prosessen er irreversibel, men du kan alltid konfigurere denne brukeren ved å legge ham eller henne til de tillatte brukerne.';
$string['delete:requestuser:header'] = 'Slett kupongforespørsel';
$string['delete:requestuser:notfound'] = 'Brukeren som har tilgang til å be om kuponger, ble ikke funnet. Lenken kan være utdatert.';
$string['deletecertpage'] = 'Slett side';
$string['deleteconfirm'] = 'Slett bekreftelse';
$string['deletecoupons'] = 'Slett kuponger';
$string['deletecouponsconfirm'] = 'Du vil nå fjerne flere kuponger. Vær oppmerksom på at denne destruktive handlingen ikke kan angres.<br/>Er du sikker på at du vil fortsette?';
$string['deleteelement'] = 'Slett element';
$string['deleteelementconfirm'] = 'Er du sikker på at du vil slette dette elementet?';
$string['deleteissuedcertificates'] = 'Slett utstedte sertifikater';
$string['deletepageconfirm'] = 'Er du sikker på at du vil slette denne siden?';
$string['deletetemplateconfirm'] = 'Er du sikker på at du vil slette denne malen?';
$string['description'] = 'Beskrivelse';
$string['download-sample-csv'] = 'Last ned eksempel CSV-fil';
$string['downloadcoupons:buttontext'] = 'Klikk her for å starte nedlastingen';
$string['downloadcoupons:text'] = '<div>Du kan laste ned kupongene dine ved å klikke på linken nedenfor.<br/>
Vær oppmerksom på at du bare kan laste ned dette arkivet eller PDF <i>en gang</i><br/>
Så snart du har lastet ned den relaterte filen <i>vil</i> slettes.<br/>
{$a}
</div>';
$string['duplicate'] = 'Dupliser';
$string['duplicateconfirm'] = 'Duplisert bekreftelse';
$string['duplicatetemplateconfirm'] = 'Er du sikker på at du vil kopiere denne malen?';
$string['editcohortcoupon:add:desc'] = 'Legg til følgende kohorter til denne kupongen';
$string['editcohortcoupon:known'] = 'Eksisterende kupongkohorter';
$string['editcohortcoupon:known:desc'] = 'Fjern merket for eksisterende kohorter for denne kupongen som ikke bør beholdes';
$string['editcohorts'] = 'Rediger kupongkohorter';
$string['editcoursecoupon:add:desc'] = 'Legg til følgende kurs til denne kupongen';
$string['editcoursecoupon:known'] = 'Eksisterende kupongkurs';
$string['editcoursecoupon:known:desc'] = 'Fjern merket for eksisterende kurs for denne kupongen som ikke bør beholdes';
$string['editcourses'] = 'Rediger kupongkurs';
$string['editelement'] = 'Rediger element';
$string['edittemplate'] = 'Rediger mal';
$string['element:bgimage'] = 'Bakgrunnsbilde';
$string['element:border'] = 'Kantlinje';
$string['element:code'] = 'Kupongkode';
$string['element:cohort'] = 'Kohortnavn';
$string['element:course'] = 'Kursnavn(er)';
$string['element:date'] = 'Dato';
$string['element:image'] = 'Bilde';
$string['element:personname'] = '(Person) navn';
$string['element:qrcode'] = 'QR-kode';
$string['element:text'] = 'Tekst';
$string['element:text:templatevars'] = 'Definer tekstblokken din nedenfor. Du kan bruke følgende valgfrie malvariabler: {$a}';
$string['elementheight'] = 'Høyde';
$string['elementheight_help'] = 'Angi høyden på elementet. Hvis \'0\' er tillatt, beregnes det automatisk.';
$string['elementname'] = 'Elementnavn';
$string['elementname_help'] = 'Dette vil være navnet som brukes for å identifisere dette elementet når du redigerer et sertifikat. Merk: dette vises ikke i PDF- en.';
$string['elementplugins'] = 'Element- programtillegg';
$string['elements'] = 'Elementer';
$string['elements_help'] = 'Dette er listen over elementer som skal vises på sertifikatet.

Merk: Elementene er gjengitt i denne rekkefølgen. Rekkefølgen kan endres ved å bruke pilene ved siden av hvert element.';
$string['elementwidth'] = 'Bredde';
$string['elementwidth_help'] = 'Angi bredden på elementet. Hvis \'0\' er tillatt, beregnes det automatisk.';
$string['email:templatevars'] = 'Definer e-postinnholdet ditt nedenfor. Du kan bruke følgende valgfrie variabler: {$a}';
$string['emailbody'] = 'E-posttekst';
$string['enrolperiod:extension'] = 'Varigheten av {$a}';
$string['enrolperiod:indefinite'] = '<i>Ubestemt</i>';
$string['err:batchid'] = 'Partinavnet er allerede i bruk. Velg et annet navn, eller la feltet stå tomt.';
$string['err:bulkaction:typ:diff:msg'] = 'Massehandlingen kan ikke fullføres på grunn av det faktum at de valgte kupongene har forskjellige typer.<br/>Dette skjer når noen av de utvalgte kupongene har kursoppgaver, mens noen av de andre kupongene har kohortoppgaver.';
$string['err:bulkaction:typ:diff:title'] = 'Kan ikke fullføre massehandling';
$string['err:choose:atleastone'] = 'Vennligst velg et kurs';
$string['err:choose:maxamount'] = 'Du har kun lov til å velge {$a} kurs totalt';
$string['err:codesize:left'] = 'Kodestørrelsesfeil: for {$a->want} kuponger på {$a->size} tegn har vi {$a->left} spor igjen (gitt gjeldende tegnalternativer)';
$string['err:coupon:editcohorts:nclaimed'] = 'Kan ikke redigere kupong kohorter: {$a->claimed} kuponger har blitt hevdet allerede.';
$string['err:coupon:editcohorts:ntypes'] = 'Kan ikke redigere kupongkohorter: ditt valg inneholder også kuponger av følgende typer: {$a}.';
$string['err:coupon:editcourses:nclaimed'] = 'Kan ikke redigere kupong kurs: {$a->claimed} kuponger har allerede blitt hevdet.';
$string['err:coupon:editcourses:ntypes'] = 'Kan ikke redigere kupong kurs: ditt valg inneholder også kuponger av følgende typer: {$a}.';
$string['err:coupon:generic'] = 'Noe gikk galt. Vennligst kontakt systemadministratoren';
$string['err:download-not-exists'] = 'Arkivet du vil laste ned finnes ikke lenger<br/>
Mest sannsynlig har du allerede lastet ned arkivet.<br/>
Hvis du er helt sikker på at du har <i>ikke</i> lastet ned de genererte kupongene selv, vennligst kontakt systemadministratoren.';
$string['err:editcoupon:notcohortcoupon'] = 'Underforstått kupong er ikke en kohorttype kupong: kan ikke fortsette';
$string['err:editcoupon:notcoursecoupon'] = 'Underforstått kupong er ikke en kupong for kurstype: kan ikke fortsette';
$string['err:expiration:date'] = 'Utløpsdato er ugyldig (må være etter {$a})';
$string['err:flags:nonumericonly'] = 'Tall bare kupongkoder ikke tillatt';
$string['err:idnumber-not-unique'] = 'ID-nummer må være unikt';
$string['err:myrequests:finalized'] = 'Denne kupongforespørselen er allerede fullført.';
$string['err:not-a-requestuser'] = 'Du har ikke nok rettigheter til å få tilgang til denne siden';
$string['err:overflow'] = 'Mer enn {$a} resultater funnet for søket ditt: Vennligst avgrens søket';
$string['err:revert:params'] = 'Utilstrekkelige parametere gitt (forvent: procid eller modid)';
$string['err:revertcohortmod:sourcecohortnotexists'] = 'Kan ikke returnere: original kohort eksisterer ikke lenger';
$string['err:revertcohortmod:targetcohortnotexists'] = 'Kan ikke returnere: målkohorten eksisterer ikke lenger';
$string['err:revertcoursemod:sourcecoursenotexists'] = 'Kan ikke gå tilbake: originalt emne eksisterer ikke lenger';
$string['err:revertcoursemod:targetcoursenotexists'] = 'Kan ikke gå tilbake: målkurs eksisterer ikke lenger';
$string['err:tab:enablemycouponsforru'] = '"Mine kuponger" er ikke aktivert for visning.';
$string['err:tab:enablemyprogressforru'] = 'Aktiver "min fremgang"';
$string['err:template:delete'] = 'Mal kunne ikke slettes';
$string['err:template:duplicate'] = 'Mal kunne ikke dupliseres';
$string['error:already-enrolled-in-cohorts'] = 'Du har allerede blitt registrert i alle kohorter';
$string['error:already-enrolled-in-courses'] = 'Du har allerede vært innmeldt i alle kurs';
$string['error:alternative_email_invalid'] = 'Hvis du har merket av for \'bruk alternativ e-post\', bør dette feltet inneholde en gyldig e-postadresse.';
$string['error:alternative_email_required'] = 'Hvis du har merket \'bruk alternativ e-post\', er dette feltet påkrevd.';
$string['error:cohort-not-found'] = 'Fant ikke kohorten';
$string['error:cohort_sync'] = 'Det oppstod en feil under synkronisering av kohortene. Ta kontakt med kundestøtte.';
$string['error:coupon:generator'] = 'Feil oppstod i generatoren:<br/>{$a}';
$string['error:coupon_already_used'] = 'Kupongen med denne koden har allerede blitt brukt.';
$string['error:coupon_already_used_other'] = 'Kupongen med denne koden har allerede blitt brukt av noen andre.';
$string['error:coupon_already_used_self'] = 'Kupongen med denne koden har allerede blitt brukt av deg.';
$string['error:coupon_amount-recipients-both-set'] = 'Oppgi et antall kuponger for å generere ELLER en csv liste over mottakere.';
$string['error:coupon_amount-recipients-both-unset'] = 'Enten dette feltet eller feltet Mottakere må angis.';
$string['error:coupon_amount_too_high'] = 'Vennligst skriv inn en amonut mellom {$a->min} og {$a->max}.';
$string['error:coupon_reserved'] = 'Kupongen med denne koden er reservert for en annen bruker.';
$string['error:course-coupons-not-copied'] = 'En feil oppstod under forsøk på å kopiere kupong-kurs til den nye coupon_courses tabellen. Ta kontakt med kundestøtte.';
$string['error:course-not-found'] = 'Kurset ble ikke funnet.';
$string['error:group-not-found'] = 'Fant ikke gruppen';
$string['error:grouping-not-found'] = 'Fant ikke gruppering';
$string['error:invalid_coupon_code'] = 'Du har skrevet inn en ugyldig kupongkode.';
$string['error:invalid_email'] = 'Skriv inn en gyldig e-postadresse.';
$string['error:missing_cohort'] = 'Kohorten(e) som er knyttet til denne kupongen eksisterer ikke lenger. Ta kontakt med kundestøtte.';
$string['error:missing_course'] = 'Kurset som er koblet til denne kupongen eksisterer ikke lenger. Ta kontakt med kundestøtte.';
$string['error:missing_group'] = 'Gruppen(e) som er koblet til denne kupongen eksisterer ikke lenger. Ta kontakt med kundestøtte.';
$string['error:moodledata_not_writable'] = 'Din moodledata/coupon_logos-mappe er ikke skrivbar. Rett opp tillatelsene dine.';
$string['error:myrequests:user'] = 'Du har ikke lov til å utføre denne forespørselen på vegne av en annen person.';
$string['error:no-more-course-choices'] = 'Du har ikke flere kurs å velge mellom.<br/>
Det ser ut til at du allerede er påmeldt alle kursene denne kupongen er gyldig for.<br/>
<br/>Hvis du føler at dette er feil, vennligst kontakt systemadministratoren.';
$string['error:no_coupons_submitted'] = 'Ingen av dine kuponger har blitt brukt ennå.';
$string['error:nopermission'] = 'Du har ikke tillatelse til å gjøre dette';
$string['error:numeric_only'] = 'Dette feltet må være numerisk.';
$string['error:plugin_disabled'] = 'Cohort_ sync- programtillegget er deaktivert. Ta kontakt med kundestøtte.';
$string['error:recipients-columns-missing'] = 'Klarte ikke validere fila. Er du sikker på at du har skrevet inn de riktige kolonnene og skilletegnet?<br/>
Følgende kolonner <i>må</i> være til stede i den første raden med navnet nøyaktig som oppgitt: {$a}';
$string['error:recipients-email-invalid'] = 'E-postadressen {$a->email} er ugyldig. Rett den i csv-filen.';
$string['error:recipients-empty'] = 'Vennligst skriv inn minst én bruker.';
$string['error:recipients-extension'] = 'Du kan bare laste opp CSV-filer.';
$string['error:recipients-invalid'] = 'Klarte ikke validere fila. Er du sikker på at du har skrevet inn de riktige kolonnene og skilletegnet?';
$string['error:recipients-max-exceeded'] = 'Din csv-fil har overskredet maksimalt 10.000 kupongbrukere. Vennligst begrens den.';
$string['error:required'] = 'Dette feltet er obligatorisk.';
$string['error:sessions-expired'] = 'Sesjonen din er utløpt. Prøv igjen.';
$string['error:unable_to_enrol'] = 'Det oppstod en feil mens du prøvde å melde deg på det nye kurset. Ta kontakt med support.';
$string['error:validate-courses'] = 'Feil ved kursvalidering:
{$a}';
$string['error:validate-groupings'] = 'Gruppering av valideringsfeil:<br/>{$a}';
$string['error:wrong_code_length'] = 'Vennligst skriv inn et tall mellom 6 og 32.';
$string['error:wrong_doc_page'] = 'Du prøver å åpne en side som ikke finnes.';
$string['error:wrong_image_size'] = 'Den opplastede bakgrunnen har ikke den nødvendige størrelsen. Last opp et bilde med et forhold på 210 mm x 297 mm.';
$string['event:coupon:cohortreplaced'] = 'Kupong kohort erstattet';
$string['event:coupon:coursereplaced'] = 'Kupongkurs erstattet';
$string['event:coupon:used'] = 'Kupongen ble løst inn';
$string['eventelementcreated'] = 'Malelement opprettet';
$string['eventelementdeleted'] = 'Malelement slettet';
$string['eventelementupdated'] = 'Malelement oppdatert';
$string['eventpagecreated'] = 'Malside opprettet';
$string['eventpagedeleted'] = 'Malside slettet';
$string['eventpageupdated'] = 'Malsiden oppdatert';
$string['eventtemplatecreated'] = 'Mal opprettet';
$string['eventtemplatedeleted'] = 'Mal slettet';
$string['eventtemplateupdated'] = 'Mal oppdatert';
$string['exampledatawarning'] = 'Noen av disse verdiene kan bare være et eksempel for å sikre at plassering av elementene er mulig.';
$string['excluding'] = 'unntatt {$a}';
$string['expiration:date'] = 'Dato';
$string['expiration:duration'] = 'Varighet';
$string['expiration:none'] = 'Ingen';
$string['expirydate'] = 'Utløpsdato';
$string['extendaccess'] = '{$a} ekstra';
$string['extendenrol:abort-no-users'] = 'Feil: Ingen brukere har blitt funnet for hvilke påmeldinger kan utvides<br/>
Brukere kan enten alle være påmeldt på ubestemt tid eller ingen brukere er funnet for dette kurset / disse kursene.';
$string['extendusers:recipient'] = 'Mottakere';
$string['extendusers:recipient:me'] = 'Meg selv';
$string['extendusers:recipient:users'] = 'Indikert bruker(e)';
$string['extendusers:recipient_help'] = 'Denne innstillingen angir hvem som skal motta kupongkoder eller filer';
$string['findbatches:noselectionstring'] = 'Ingen partier er valgt ennå';
$string['findbatches:placeholder'] = '... velg partier ...';
$string['findcohortcourses:noselectionstring'] = 'Ingen valg gjort ennå';
$string['findcohorts:noselectionstring'] = 'ingen kohort(er) valgt ennå';
$string['findcohorts:placeholder'] = '... velg kohort(er) ...';
$string['findcourses'] = 'Tillatte kurs';
$string['findcourses:noselectionstring'] = 'Ingen kurs er valgt ennå';
$string['findcourses:placeholder'] = '... velge kurs(er) ...';
$string['findcourses_help'] = 'Kursene valgt / lagt til her vil være de eneste kursene brukeren vil få lov til å generere kuponger for<br/>
Noter deg <i>har</i> å gjøre et valg. Det er ikke mulig å la dette feltet være tomt, slik at alle kursene kan velges';
$string['findusers:noselectionstring'] = 'ingen bruker valgt ennå';
$string['findusers:placeholder'] = '... velg bruker ...';
$string['font'] = 'Skrift';
$string['font_help'] = 'Skrifttypen som brukes når dette elementet genereres.';
$string['fontcolour'] = 'Farge';
$string['fontcolour_help'] = 'Fargen på skrifttypen.';
$string['fontsize'] = 'Størrelse';
$string['fontsize_help'] = 'Størrelsen på skrifttypen i punkter.';
$string['forcelogo_exp'] = '<i>Hvis logovalg er deaktivert for denne brukeren, kan du <b>må</b> Velg en standard logo i rullegardinmenyen for å gjelde for alle kuponger forespurt av denne brukeren</i>';
$string['forcerole_exp'] = '<i>Hvis rollevalg er deaktivert for denne brukeren, kan du <b>må</b> Velg en standardrolle i rullegardinmenyen som skal gjelde for alle kuponger forespurt av denne brukeren</i>';
$string['generator:export:mail:body'] = 'Kjære {$a->fullname},<br /><br />
Du mottar denne meldingen fordi det har vært nylig genererte kuponger.<br/>
Kupongene kan lastes ned fra {$a->downloadlink} (krever innlogging til Moodle).<br />
Vær oppmerksom på at denne koblingen kun kan brukes én gang. Etter at du har lastet ned de genererte kupongene, kan denne koblingen ikke lenger brukes.<br />
Med vennlig hilsen,<br /><br />
{$a->signoff}';
$string['generator:export:mail:subject'] = 'Kuponger klar for nedlasting';
$string['generator:extendenrolment:invalidcourse'] = 'Ugyldig kurs';
$string['generator:uselogo'] = 'Opprett PDF ved hjelp av en logo (og statiske tekster)';
$string['generator:usetemplate'] = 'Opprette PDF fra en mal';
$string['generatorsettings'] = 'Innstillinger for kodegenerator';
$string['generatortype'] = 'Kildemetode';
$string['heading:administration'] = 'Administrer';
$string['heading:amountForm'] = 'Innstillinger for beløp';
$string['heading:cohortandvars'] = 'Velg kupongvariabler, kohort(er) og kurspåmeldingsvariabler';
$string['heading:cohortlinkcourses'] = 'Link kurs til kohort(er)';
$string['heading:coupon_type'] = 'Type kupong';
$string['heading:courseandvars'] = 'Velg kupongvariabler, kurs og kurspåmeldingsvariabler';
$string['heading:coursegroupingandvars'] = 'Velg kupongvariabler, kursgruppering og påmeldingsvariabler';
$string['heading:coursegroups'] = 'Koble kursgrupper til utvalgte kurs';
$string['heading:csvForm'] = 'CSV-innstillinger';
$string['heading:expiration_settings'] = 'Utløpsinnstillinger';
$string['heading:extendenrolment'] = 'Innmeldingsutvidelse';
$string['heading:general_settings'] = 'Siste innstillinger';
$string['heading:generatecoupons'] = 'Generer kuponger';
$string['heading:generatormethod'] = 'Velg hvordan du vil generere kupongene';
$string['heading:imageupload'] = 'Last opp bilde';
$string['heading:info'] = 'Informasjon';
$string['heading:input_cohorts'] = 'Velg kohort(er)';
$string['heading:input_coupon'] = 'Skriv inn kupongkode';
$string['heading:input_course'] = 'Velg kurs(er)';
$string['heading:input_groups'] = 'Velg grupper';
$string['heading:inputcoupons'] = 'Skriv inn kupongkode';
$string['heading:label_instructions'] = 'Instruksjoner';
$string['heading:mailsettings'] = 'E-postinnstillinger';
$string['heading:manualForm'] = 'Manuelle innstillinger';
$string['height'] = 'Høyde';
$string['height_help'] = 'Høyden på PDF-siden i mm. Et A4-ark er 297 mm høyt, mens Letter-formatet er 279 mm høyt.';
$string['here'] = 'her';
$string['image'] = 'Bilde';
$string['import:voucher:confirm'] = 'Importer data fra block_voucher';
$string['import:voucher:desc'] = 'Importer alle tilgjengelige og gjeldende kupongdata fra block_voucher.<br/>
Vi vil (prøve å) importere alle kuponger, lenkede kurs/kohortdata, e-postmaler og PDF-maler, selv om
vi kan <i>ikke</i> garantere en full import uten feil.<br/>
Import av de grunnleggende kupongkodene og koblede data er imidlertid mest sannsynlig å lykkes uten problemer.';
$string['indefinite'] = 'Ubestemt';
$string['intfsettings'] = 'Grensesnittinnstillinger';
$string['invalidcode'] = 'Ugyldig kode oppgitt.';
$string['invalidcolour'] = 'Ugyldig farge valgt, skriv inn et gyldig HTML-fargenavn, eller en sekssifret eller tresifret heksadesimal farge.';
$string['invalidelementwidthorheightnotnumber'] = 'Vennligst skriv inn et gyldig nummer.';
$string['invalidelementwidthorheightzeroallowed'] = 'Vennligst skriv inn et tall større enn eller lik 0.';
$string['invalidelementwidthorheightzeronotallowed'] = 'Vennligst skriv inn et tall større enn 0.';
$string['invalidheight'] = 'Høyden må være et gyldig tall større enn 0.';
$string['invalidmargin'] = 'Marginalen må være et gyldig tall større enn 0.';
$string['invalidposition'] = 'Vennligst velg et positivt tall for posisjon {$a}.';
$string['invalidwidth'] = 'Bredden må være et gyldig tall større enn 0.';
$string['knowncourses'] = 'Kjente løyper';
$string['label:alternative_email'] = 'Alternativ e-post';
$string['label:alternative_email_help'] = 'Send kuponger som standard til denne e-postadressen.';
$string['label:api_enabled'] = 'Aktiver API';
$string['label:api_enabled_desc'] = 'Kupong-API-et gjør det mulig å generere kuponger fra et eksternt system.';
$string['label:api_password'] = 'API Passord';
$string['label:api_password_desc'] = 'Passordet som kan brukes til å generere en kupong ved hjelp av API.';
$string['label:api_user'] = 'API Bruker';
$string['label:api_user_desc'] = 'Brukernavnet som kan brukes til å generere en kupong ved hjelp av API.';
$string['label:batchid'] = 'Partinavn';
$string['label:batchid_help'] = 'Gi partiet et navn, slik at du kan identifisere det senere.<br/>
Partinavnet gjør det lettere å finne igjen de genererte kupongene.<br/>
Hvis du ikke oppgir et navn, genereres det automatisk.';
$string['label:buttonclass'] = 'Knapp / lenke klasse';
$string['label:buttonclass_desc'] = 'Velg knappeklasse; dette påvirker måten lenker vises på';
$string['label:ccactivatesuspended'] = 'Gjenaktiver suspendert påmelding (kun kurskuponger)?';
$string['label:ccactivatesuspended_help'] = 'Hvis en bruker prøver å løse inn en kupongkode og allerede har en <i>suspendert</i> påmelding til kurset, justerer og reaktiverer denne innstillingen påmeldingen. Startdatoen og varigheten justeres også ved behov. Hvis innstillingen er av, endres ikke suspenderte påmeldinger.';
$string['label:ccupdateactiveenrolments'] = 'Oppdatere aktivere påmeldinger?';
$string['label:ccupdateactiveenrolments_help'] = 'Når aktivert, vil eksisterende påmeldinger bli oppdatert (det vil si at detaljene for påmeldingen, for eksempel start- og sluttdato, vil bli oppdatert hvis det er aktuelt)';
$string['label:claimworkflow'] = 'Kupong hevder arbeidsflyt';
$string['label:claimworkflow_help'] = 'Denne innstillingen endrer måten å kreve kuponger på. For øyeblikket fungerer dette KUN for kuponger av emnetype. Definerte arbeidsflyter:<br/>{$a}';
$string['label:cleanupage'] = 'Høyeste alder?';
$string['label:cleanupage_help'] = 'Angi maksimumsalderen for en ubrukt kupong før den fjernes';
$string['label:cohort'] = 'Kohort';
$string['label:connected_courses'] = 'Tilkoblet(e) kurs';
$string['label:coupon_amount'] = 'Antall kuponger';
$string['label:coupon_amount_help'] = 'Dette er mengden kuponger som vil bli generert. Vennligst bruk dette feltet ELLER feltmottakerne, ikke begge.';
$string['label:coupon_code'] = 'Kupongkode';
$string['label:coupon_code_flags'] = 'Kode generator flagg';
$string['label:coupon_code_flags_help'] = 'Velg standard tegnsett som skal brukes når du genererer kupongkoder';
$string['label:coupon_code_help'] = 'Kupongkoden er den unike koden som er knyttet til hver enkelt kupong. Du kan finne denne koden på kupongen din.';
$string['label:coupon_code_length'] = 'Kodelengde';
$string['label:coupon_code_length_help'] = 'Antall tegn i kupongkoden.';
$string['label:coupon_cohorts'] = 'Kohort(er)';
$string['label:coupon_cohorts_help'] = 'Velg en eller flere kohorter som brukerne dine vil bli registrert i.';
$string['label:coupon_connect_course'] = 'Legg til kurs(er)';
$string['label:coupon_connect_course_help'] = 'Velg alle kurs du ønsker å legge til i kohorten.
 <br /><b><i>Merk: </i></b>Alle brukere som allerede er registrert i denne kohorten vil også bli registrert i de valgte kursene!';
$string['label:coupon_courses'] = 'Kurs(er)';
$string['label:coupon_courses_help'] = 'Velg emnene brukerne dine skal registreres i.';
$string['label:coupon_email'] = 'E-postadresse';
$string['label:coupon_email_help'] = 'Dette er e-postadressen de genererte kupongene vil bli sendt til.';
$string['label:coupon_groups'] = 'Legg til gruppe(r)';
$string['label:coupon_groups_help'] = 'Velg gruppene du ønsker at brukerne dine skal være påmeldt ved påmelding til kursene.';
$string['label:coupon_recipients'] = 'Mottakere';
$string['label:coupon_recipients_help'] = 'Med dette feltet kan du laste opp en csv-fil med brukere.';
$string['label:coupon_recipients_txt'] = 'Mottakere';
$string['label:coupon_recipients_txt_help'] = 'I dette feltet kan du gjøre de siste endringene i den opplastede csv-filen.';
$string['label:coupon_role'] = 'Rolle';
$string['label:coupon_role_help'] = 'Velg hvilken rolle kuponger skal konfigureres med, eller la være tom for den konfigurerte standarden (vanligvis student).';
$string['label:coupon_type'] = 'Generer kupong(er) for';
$string['label:coupon_type_help'] = 'Kupongene vil bli generert basert på enten kurset eller en eller flere kohorter.';
$string['label:coursedisplay'] = 'Navngivning av banevisning';
$string['label:coursedisplay_help'] = 'Emnenavn vises i ulike (kupong) oversikter ved hjelp av den konfigurerte navnekonvensjonen';
$string['label:coursefullname'] = 'Kursets fulle navn(er)';
$string['label:coursenameappendidnumber'] = 'Ta med idnummer i navn på emnevisning?';
$string['label:coursenameappendidnumber_help'] = 'Hvis satt, vil id-nummeret til emnet, hvis det er til stede, bli lagt til i emnenavnet.';
$string['label:courseshortname'] = 'Kurs kort navn (er)';
$string['label:current_image'] = 'Nåværende kupongbakgrunn';
$string['label:date_send_coupons'] = 'Sende dato';
$string['label:date_send_coupons_help'] = 'Datoen kupongene vil bli sendt til mottakeren (e).';
$string['label:defaultenrolmentperiod'] = 'Standard påmeldingsperiode';
$string['label:defaultenrolmentperiod_help'] = 'Sett til 0 for ubegrenset påmelding';
$string['label:defaultgeneratecodesonly'] = 'Standard for "kun genererte koder"';
$string['label:defaultgeneratecodesonly_help'] = 'Dette vil fungere som standardinnstillingen for generatoren for "bare generere koder"';
$string['label:defaultlogo'] = 'Standard logo';
$string['label:defaultlogo_help'] = 'Velg logoen som vil bli tvunget på alle kuponger for denne brukeren';
$string['label:defaultrole'] = 'Standardrolle';
$string['label:defaultrole_help'] = 'Dette vil være standardrollen som brukere vil bli tildelt når de hevder en kupong';
$string['label:displayinputhelp'] = 'Vis hjelpetekst for kuponginntasting';
$string['label:displayinputhelp_help'] = 'Aktiver dette alternativet for å vise en tekst for sluttbrukere over kupongoppføringsfeltet.';
$string['label:displayregisterhelp'] = 'Vis hjelpetekst for registrering';
$string['label:displayregisterhelp_help'] = 'Aktiver dette alternativet for å vise en hjelpetekst for registrering for den ikke- registrerte sluttbrukeren.<br/>
Dette vil vise en kort forklaring over lenken i blokken brukere kan klikke for å registrere en ny konto med en kupongkode.';
$string['label:email_body'] = 'E-postmelding';
$string['label:email_body_help'] = 'E-postmeldingen som vil bli sendt til mottakerne av kupongene.';
$string['label:enablecleanup'] = 'Muliggjør opprydding av ubrukte kuponger?';
$string['label:enablecleanup_help'] = 'Kryss av her for å automatisk rense (fjerne) ubrukte kuponger';
$string['label:enableeditcohorts'] = 'Aktiver endring av kohort kuponger?';
$string['label:enableeditcohorts_help'] = 'Når aktivert, kohort kuponger som har vært ubrukt er lov til å bli redigert. Dette betyr at kohort referanser for disse kupongene kan endres.<br/><strong>Vennligst vær oppmerksom på at dette er avansert oppførsel og kan føre til uventede bivirkninger, avhengig av hvordan kuponger brukes.</strong>';
$string['label:enableeditcourses'] = 'Aktiver endring av kurskuponger?';
$string['label:enableeditcourses_help'] = 'Når det er aktivert, kan emnekuponger som har vært ubrukte redigeres. Dette betyr at emnereferansene for disse kupongene kan endres.<br/><strong>Vennligst vær oppmerksom på at dette er avansert oppførsel og kan føre til uventede bivirkninger, avhengig av hvordan kuponger brukes.</strong>';
$string['label:enablemycouponsforru'] = 'Aktiver "mine kuponger"';
$string['label:enablemycouponsforru_help'] = 'Denne innstillingen aktiverer / deaktiverer en tabell for forespørselsbrukere der de kan se kupongene sammen
med status (brukt/ubrukt) og annen informasjon';
$string['label:enablemyprogressforru'] = 'Aktiver "min fremgang"';
$string['label:enablemyprogressforru_help'] = 'Denne innstillingen aktiverer / deaktiverer en fremdriftsrapport for forespørselsbrukere for kupongkoder
som eies av dem.';
$string['label:enrolment_period'] = 'Påmeldingsperiode';
$string['label:enrolment_period_help'] = 'Periode (i dager) brukeren vil bli registrert i kursene. Hvis satt til 0 ingen slutt vil bli utstedt.';
$string['label:enrolment_perioddefault'] = 'Standard påmeldingsperiode';
$string['label:enter_coupon_code'] = 'Vennligst skriv inn kupongkoden din her';
$string['label:extendperiod'] = 'Forlengelse av innmeldingsperioden';
$string['label:extendperiod:desc'] = 'Konfigurer den valgfrie forlengelsesperioden nedenfor. Hvis <i>ikke</i> aktivert eller satt til 0, påmelding vil bli til ubestemt påmelding';
$string['label:extendusers:desc'] = 'Velg en eller flere brukere nedenfor.<br/>
Du vil bare se brukere som har <i>håndbok</i> innmelding og har sluttdato satt til sine innmeldinger.';
$string['label:font'] = 'Skrift som skal brukes for PDF';
$string['label:font_help'] = 'Velg skrifta som skal brukes når PDF- en genereres. I de fleste tilfeller er standardinnstillingene tilstrekkelige.<br/>
Hvis du trenger spesiell språkstøtte (kyrillisk, arabisk, farsi, etc), kan det være lurt å velge en annen skrift.
';
$string['label:forceenableemailregistration'] = 'Tvinge aktivere selvregistrering via e-post';
$string['label:forceenableemailregistration_help'] = 'Hvis aktivert, vil dette tillate folk å registrere seg via e-postautentisering, selv om dette er deaktivert som selvregistreringsmetode.';
$string['label:courses_to_show_in_findcourses_dropdown'] = 'Kurs som skal vises i rullegardinlisten';
$string['label:courses_to_show_in_findcourses_dropdown_help'] = 'Skriv inn ID-ene til kursene du vil vise i rullegardinlisten. Skill flere ID-er med komma.<br><br>
<b>Eksempel:</b> 123,2,1,5,45';
$string['label:forcelogo'] = 'Tvunget logo';
$string['label:forcelogo_help'] = 'Velg logoen som vil bli tvunget på alle kuponger for denne brukeren';
$string['label:forcerole'] = 'Tvungen rolle';
$string['label:forcerole_help'] = 'Velg rollen som vil bli tvunget på alle kuponger for denne brukeren';
$string['label:generate_pdfs'] = 'Generer separate PDF-filer';
$string['label:generate_pdfs_help'] = 'Du kan velge her hvis du vil motta kupongene dine i enten en enkelt fil eller hver kupong i en egen PDF-fil.';
$string['label:generatecodesonly'] = 'Generer kun koder';
$string['label:generatecodesonly_help'] = 'Hvis du aktiverer dette alternativet, vil bare koder bli generert.<br/>
Dette betyr at hele e-postalternativet og opprette PDF-filer vil bli hoppet over!';
$string['label:groupingselectactiveonly'] = 'Kun aktive påmeldinger?';
$string['label:groupingselectactiveonly_help'] = 'Hvis ikke sjekket, vil alle kurs bli sjekket for påmelding, inkludert aktive.<br/>
Dette betyr at selv inaktive / utløpte påmeldinger vil telle mot kursene brukeren innløser kupongen er påmeldt.<br/>
Alle kurs den innløsende personen kan velge vil bli kompensert for kurs han eller hun er alreay registrert i';
$string['label:hidetabs'] = 'Faner å skjule';
$string['label:hidetabs_help'] = 'Velg fanene du ikke bruker og ønsker å skjule fra grensesnittet.';
$string['label:image'] = 'Kupongbakgrunn';
$string['label:image_desc'] = 'Bakgrunn som skal plasseres i de genererte kupongene';
$string['label:info_coupon_cohort_courses'] = 'Informasjon på siden: Kohortkurs';
$string['label:info_coupon_cohorts'] = 'Informasjon på siden: Velg kohorter';
$string['label:info_coupon_confirm'] = 'Informasjon på siden: Bekreft kupong';
$string['label:info_coupon_course'] = 'Informasjon på siden: Velg kurs';
$string['label:info_coupon_course_groups'] = 'Informasjon på siden: Velg kursgrupper';
$string['label:info_coupon_type'] = 'Informasjon på siden: Velg kupongtype';
$string['label:info_desc'] = 'Informasjonen som vises ovenfor skjemaet.';
$string['label:info_imageupload'] = 'Informasjon på siden: Last opp bilde';
$string['label:logo'] = 'Kupong logo/bakgrunn';
$string['label:mailusers'] = 'Send kuponger via e-post til utvalgte kursdeltakere.';
$string['label:max_coupons'] = 'Maksimal kuponger';
$string['label:max_coupons_desc'] = 'Antall kuponger som kan opprettes på en gang.';
$string['label:no_courses_connected'] = 'Det er ingen kurs knyttet til denne kohorten.';
$string['label:no_groups_selected'] = 'Det er ingen grupper knyttet til disse kursene ennå.';
$string['label:personalsendpdf'] = 'Send PDF med personlige kuponger?';
$string['label:personalsendpdf_help'] = 'Hvis aktivert, vil dette inkludere PDF-filen når du sender kuponger til personlige mottakere.<br/>
Vær oppmerksom på at når dette er deaktivert, e-post for mottakere av personlige kuponger <i>bør</i> ha et kupongkodefelt / malvariabel.<br/>
Hvis denne malvariabelen mangler og ingen PDF-filer sendes, vil mottakeren ikke vite hvilken kupongkode som skal legges inn.
';
$string['label:redirect_url'] = 'Omdiriger URL';
$string['label:redirect_url_help'] = 'Destinasjonsbrukerne vil bli sendt til etter å ha skrevet inn kupongkoden.';
$string['label:renderqrcode'] = 'Bruk QR-kode?';
$string['label:renderqrcode_help'] = 'Aktiver eller deaktiver dette alternativet for å inkludere QR-koder i den genererte PDF-filen.';
$string['label:selected_cohort'] = 'Utvalgt(e) kohort(er)';
$string['label:selected_courses'] = 'Utvalgte kurs';
$string['label:selected_groups'] = 'Utvalgte grupper';
$string['label:seperatepersonalcoupontab'] = 'Legg til separat personlig kupongfane?';
$string['label:seperatepersonalcoupontab_help'] = 'Hvis aktivert, vil dette inkludere en ekstra fane som er spesifikk for personlige kuponger.<br/>
Selvfølgelig vil standard brukte / ubrukte kupongfaner være tilgjengelige uansett hva og personlige kuponger <i>vil</i> alltid være tilgjengelig på disse fanene.<br/>
Derfor påvirker denne innstillingen ikke brukt / ubrukt kuponger faner.
';
$string['label:showform'] = 'Generatoralternativer';
$string['label:type_cohorts'] = 'Innmelding i kohort(er)';
$string['label:type_course'] = 'Kurspåmelding';
$string['label:type_coursegrouping'] = 'Kursgruppering (velg X ut av Y kurs for å melde deg på)';
$string['label:use_alternative_email'] = 'Send til alternativ e-post';
$string['label:use_alternative_email_help'] = 'Når det er avkrysset, vil det som standard bruke e-postadressen som er oppgitt i Alternativ e-post-feltet.';
$string['label:useloginlayoutonsignup'] = 'Bruk \'innlogging\' sideoppsett på intern registrering?';
$string['label:useloginlayoutonsignup_help'] = 'Hvis aktivert, vil dette bruke standard \'login\' sideoppsett på den interne registreringssiden.<br/>
Dette betyr at registreringssiden er fratatt alle topptekster og bunntekster, og bare gir selve registreringsskjemaet.';
$string['label:users'] = 'Bruker(e)';
$string['label:wf2abortifanyenrolled'] = 'Arbeidsflyt 2: Avbryt behandling hvis ikke alle registrert?';
$string['label:wf2abortifanyenrolled_help'] = 'Når du bruker arbeidsflyt 2, angir denne innstillingen om vi avbryter prosessen (dermed ikke kreve kupongen)
Når brukeren er <i>ikke</i> innmeldt i alle kurs (kontrollert) eller hvis vi oppretter / oppdaterer alle påmeldinger.';
$string['landscape'] = 'Landskap';
$string['languageoptions'] = 'Tvunget språk';
$string['leftmargin'] = 'Venstre marg';
$string['leftmargin_help'] = 'Dette er venstre marg av PDF-filen i mm.';
$string['letters'] = 'Små bokstaver';
$string['load'] = 'Last inn';
$string['load_mailtemplate'] = 'E-postmal';
$string['load_mailtemplate_help'] = 'Velg en e- postmal. Vær oppmerksom på: dette vil oppdatere siden for å laste inn innholdet i e- postmalen';
$string['loadtemplate'] = 'Last inn mal';
$string['loadtemplatemsg'] = 'Er du sikker på at du vil laste denne malen? Dette vil fjerne alle eksisterende sider og elementer for dette sertifikatet.';
$string['logo:default'] = 'Standard logo';
$string['logo:none'] = 'Ikke bruk logo';
$string['logomanager:desc'] = 'Administrer logoer som kan brukes på kupongene i PDF-format.<br/>
Vær oppmerksom på størrelsen på bildene du laster opp.<br/>
Du <i>bør</i> bare bruke A4-bilder med 300 dpi (2480 × 3508 piksler).<br/>
<i>Alle</i> andre bildestørrelser kan gi uventede resultater.
';
$string['mailtemplates'] = 'Administrer e-postmaler';
$string['mailtemplates:title'] = 'Administrer e-postmaler';
$string['managetemplates'] = 'Administrer maler';
$string['managetemplatesdesc'] = 'Denne lenken tar deg til en ny skjerm der du vil kunne administrere maler som brukes av malaktiviteter i emner.';
$string['massaction'] = 'Velg massehandling';
$string['messageprovider:coupon_notification'] = 'Kuponger generert melding';
$string['messageprovider:coupon_task_notification'] = 'Personlige kuponger sendt ut varsel';
$string['missing_config_info'] = 'Sett din ekstra informasjon her - som skal settes opp i den globale konfigurasjonen av blokken.';
$string['modify'] = 'Rediger';
$string['name'] = 'Navn';
$string['nametoolong'] = 'Du har overskredet den tillatte maksimumslengden for navnet';
$string['noimage'] = 'Ikke noe bilde';
$string['notemplates'] = 'Ingen maler';
$string['notify:already_enrolled_in_course_list'] = 'Du er allerede påmeldt i kurs: {$a}';
$string['notify:already_enrolled_in_course_list_all_suspended'] = 'Du er allerede påmeldt: {$a->suspendedcourses}. Alle disse påmeldingene er suspendert.';
$string['notify:already_enrolled_in_course_list_with_suspended'] = 'Du er allerede aktivt registrert i: {$a->activecourses}. Du har inaktive påmeldinger i: {$a->suspendedcourses}';
$string['notify:already_enrolled_in_courses'] = 'Du er allerede påmeldt';
$string['notify:now_enrolled_in_courses'] = 'Du er nå påmeldt i kurs: {$a}';
$string['numbersuffix_nd_as_in_second'] = 'nd';
$string['numbersuffix_rd_as_in_third'] = 'rd';
$string['numbersuffix_st_as_in_first'] = 'st';
$string['numcourses'] = 'Maks antall kurs å velge';
$string['numeric'] = 'Tall';
$string['options'] = 'Valg';
$string['othersettings'] = 'Andre innstillinger';
$string['page'] = 'Side {$a}';
$string['page:generate_coupon.php:title'] = 'Generer kuponger';
$string['page:generate_coupon_step_five.php:title'] = 'Generer kuponger';
$string['page:generate_coupon_step_four.php:title'] = 'Generer kuponger';
$string['page:generate_coupon_step_three.php:title'] = 'Generer kuponger';
$string['page:generate_coupon_step_two.php:title'] = 'Generer kuponger';
$string['page:unused_coupons.php:title'] = 'Ubrukte kuponger';
$string['pdf-meta:keywords'] = 'Moodle Kupong';
$string['pdf-meta:subject'] = 'Moodle Kupong';
$string['pdf-meta:title'] = 'Moodle Kupong';
$string['pdf:titlename'] = 'Moodle Kupong';
$string['pdf_generated'] = 'Kupongene er vedlagt denne e-posten i PDF-filer.<br /><br />';
$string['pdfmerge'] = 'PDF-utgang';
$string['pdfsettings'] = 'PDF-innstillinger';
$string['pluginname'] = 'Kupong';
$string['portrait'] = 'Portrett';
$string['posx'] = 'Posisjon X';
$string['posx_help'] = 'Dette er posisjonen i mm fra øvre venstre hjørne du ønsker elementets referansepunkt å finne i x-retningen.';
$string['posy'] = 'posisjon Y';
$string['posy_help'] = 'Dette er posisjonen i mm fra øverste venstre hjørne du ønsker elementets referansepunkt å finne i y-retningen.';
$string['preview-pdf'] = 'Forhåndsvisning PDF';
$string['print'] = 'Skriv ut';
$string['privacy:metadata:block_coupon'] = 'Kupongblokken lagrer kupong / kupongkoder og lenker brukere som har hevdet det';
$string['privacy:metadata:block_coupon:claimed'] = 'Om kupongen ble løst inn';
$string['privacy:metadata:block_coupon:email_body'] = 'Innholdet i e-posten som en (personlig) kupong er sendt, hvis i det hele tatt';
$string['privacy:metadata:block_coupon:for_user_email'] = 'E-postadresse til personen som en (personlig) kupong sendes til, hvis i det hele tatt';
$string['privacy:metadata:block_coupon:for_user_gender'] = 'Kjønn på personen som en (personlig) kupong er sendt til, hvis i det hele tatt';
$string['privacy:metadata:block_coupon:for_user_name'] = 'Navn på personen som en (personlig) kupong er sendt til, hvis i det hele tatt';
$string['privacy:metadata:block_coupon:roleid'] = 'Rolle-ID som skal tildeles / av den tildelte kupongen';
$string['privacy:metadata:block_coupon:submission_code'] = 'Kupong abonnementskode';
$string['privacy:metadata:block_coupon:timecreated'] = 'Tidspunkt for opprettelse av post';
$string['privacy:metadata:block_coupon:timeexpired'] = 'Utløpsdato for kupongen';
$string['privacy:metadata:block_coupon:timemodified'] = 'Tidspunkt for når posten endres';
$string['privacy:metadata:block_coupon:userid'] = 'Den primære databasenøkkelen til Moodle-brukeren';
$string['privacy:metadata:block_coupon_requests:clientref'] = 'Kundereferanse';
$string['privacy:metadata:block_coupon_requests:configuration'] = 'Spesifikk konfigurasjon';
$string['privacy:metadata:block_coupon_requests:denied'] = 'Om søknaden ble avslått eller ikke';
$string['privacy:metadata:block_coupon_requests:finalized'] = 'Hvorvidt forespørselen ble fullført eller ikke';
$string['procid'] = 'Prosess-ID';
$string['promo'] = 'Kupong-plugin for Moodle';
$string['promodesc'] = 'Denne plugin er skrevet av Sebsoft Managed Hosting & Software Development
(<a href=\'http://www.sebsoft.nl/\' target=\'_new\'>http://sebsoft.nl</a>).<br /><br />
{$a}<br /><br />';
$string['rearrangeelements'] = 'Reposisjonselementer';
$string['rearrangeelementsheading'] = 'Dra og slipp elementer for å endre hvor de er plassert på sertifikatet.';
$string['recipient:gender'] = 'Kjønn';
$string['recipient:name'] = 'Mottakernavn';
$string['recipient:none'] = 'Ingen';
$string['recipient:selected:users'] = 'Utvalgte brukere';
$string['recipients'] = 'Mottakere';
$string['refpoint'] = 'Referansepunktplassering';
$string['refpoint_help'] = 'Referansepunktet er plasseringen av et element hvorfra dets x- og y-koordinater bestemmes. Det er indikert med \'+\' som vises i midten eller hjørnene av elementet.';
$string['remove-count'] = 'Dette vil fjerne <i>{$a}</i> kupong(er)';
$string['removecourse'] = 'Fjern kurs \'{$a}\' fra alternativer';
$string['replacecohorts'] = 'Erstatt kohort(er)';
$string['replacecohorts:err:nocoupons'] = 'Ingen uavhentede kohorttype kuponger eksisterer';
$string['replacecourses'] = 'Erstatt bane(r)';
$string['replacecourses:err:nocoupons'] = 'Ingen uavhentede emnetype kuponger eksisterer';
$string['replacetemplate'] = 'Erstatt';
$string['report:cohorts'] = 'Kohort';
$string['report:coupon_code'] = 'Abonnementskode';
$string['report:dateformat'] = '%d-%m-%Y %H:%M:%S';
$string['report:dateformatymd'] = '%d-%m-%Y';
$string['report:download-excel'] = 'Last ned ubrukte kuponger';
$string['report:enrolperiod'] = 'Påmeldingsperiode';
$string['report:for_user_email'] = 'Planlagt for';
$string['report:for_user_name'] = 'Mottakernavn';
$string['report:heading:action'] = 'Handling(er)';
$string['report:heading:cohortname'] = 'Kohort(er)';
$string['report:heading:coupon'] = 'Kupong';
$string['report:heading:couponcode'] = 'Brukt kode';
$string['report:heading:coursename'] = 'Kursnavn';
$string['report:heading:coursetype'] = 'Kurstype';
$string['report:heading:datecomplete'] = 'Dato fullført';
$string['report:heading:datestart'] = 'Startdato';
$string['report:heading:errormessage'] = 'Feil';
$string['report:heading:errortype'] = 'Type';
$string['report:heading:grade'] = 'Karakter';
$string['report:heading:iserror'] = 'Er det feil?';
$string['report:heading:status'] = 'Status';
$string['report:heading:timecreated'] = 'Dato';
$string['report:heading:type'] = 'Type';
$string['report:heading:user'] = 'Bruker';
$string['report:immediately'] = 'Umiddelbart';
$string['report:issend'] = 'Er sendt';
$string['report:owner'] = 'Eier';
$string['report:senddate'] = 'Sende dato';
$string['report:status_completed'] = 'Kurs fullført';
$string['report:status_not_started'] = 'Kurset har ikke startet ennå';
$string['report:status_started'] = 'Kurset startet';
$string['report:timeexpired'] = 'Utløper';
$string['request:accept:content'] = '<p>Kjæreste {$a->fullname}</p>,
<p>Du mottar denne meldingen fordi de etterspurte kupongene dine er generert.<br/>
Kupongene er tilgjengelige for nedlasting i e-læringsmiljøet.<br /><br />
Vennligst klikk {$a->downloadlink} for å få kuponger</p>{$a->custommessage}
<p>Med vennlig hilsen,<br /><br />
{$a->signoff}</p>';
$string['request:accept:custommessage'] = '<p>Følgende kommentar er lagt til for deg: {$a}</p>';
$string['request:accept:heading'] = 'Godta denne kupongforespørsel';
$string['request:accept:subject'] = 'Kupongforespørsel akseptert.';
$string['request:adduser:heading'] = 'Legge til en bruker som kan gjøre kupongforespørsler';
$string['request:adduser:info'] = 'Velg en bruker som vil få lov til å gjøre kupongforespørsler nedenfor.<br/>
Du kan begynne å skrive i velgeren nedenfor for å begrense brukersøket.<br/>
Når du har valgt brukeren, vennligst klikk neste og du vil bli omdirigert til ytterligere konfigurere innstillingene for denne brukeren.
';
$string['request:coupons'] = 'Bestill kuponger';
$string['request:deny:heading'] = 'Nekt denne kupongforespørselen';
$string['request:deny:subject'] = 'Kupongforespørsel avslått.';
$string['request:info'] = 'Forespørsel om {$a->amount} kuponger';
$string['request:message'] = 'Brukermelding';
$string['request:sendmessage'] = 'Informere brukeren?';
$string['requestusersettings'] = 'Be om brukerinnstillinger';
$string['requestusersettings_desc'] = 'Denne delen har alternativer for å begrense kupongforespørselsbrukeres grensesnitt.<br/>
Disse innstillingene er spesielt innført for å begrense hva forespørselen brukere kan se.<br/>
For GDPR-samsvar kan det være lurt å deaktivere noen av disse alternativene.';
$string['required:atleastonecohortorcourse'] = 'Velg minst ett kurs eller én kohort.';
$string['requiredtimenotmet'] = 'Du må bruke minst {$a->requiredtime} minutter i kurset før du kan få tilgang til dette sertifikatet.';
$string['revert:confirm'] = 'Jeg forstår og ønsker å tilbakestille endringene.';
$string['revert:mod'] = 'Dette er en enkelt elementreversjon for post med ID {$a}.';
$string['revert:numfailed'] = '{$a} reversjoner kunne ikke gjøres (data reflekterer ikke lenger riktig / nåværende tilstand eller kupong ble hevdet).';
$string['revert:numsuccess'] = '{$a} kuponger er tilbakeført.';
$string['revert:proc'] = 'Dette er en batch-reversjon for poster med prosess-ID {$a}.';
$string['revertcohortmod'] = 'Tilbakestill kohortmodifikasjon(er).';
$string['revertcohortmod:descriptor'] = '<div class="alert alert-info">Du er i ferd med å tilbakestille kohort modifikasjoner gjort til {$a->numitems} kuponger.<br/>
{$a->extinfo}<br/>
Reversjon vil bety at vi vil angre handlingen hvor kohort {$a->fromname} ({$a->fromidnumber}) ble oppdatert til {$a->toname} ({$a->toidnumber}).<br/><br/>
Vær oppmerksom på at de(n) relevante endringsposten(e) vil bli fjernet som en del av prosessen.
</div>';
$string['revertcoursemod'] = 'Angre kursendringene.';
$string['revertcoursemod:descriptor'] = '<div class="alert alert-info">Du er i ferd med å tilbakestille kursendringer gjort til {$a->numitems} kuponger.<br/>
{$a->extinfo}<br/>
Tilbakeføring vil bety at vi vil angre handlingen der kurs {$a->fromname} ({$a->fromidnumber}) ble oppdatert til {$a->toname} ({$a->toidnumber}).<br/><br/>
Vær oppmerksom på at de(n) relevante endringsposten(e) vil bli fjernet som en del av prosessen.
</div>';
$string['revertmod'] = 'Tilbakestill endring av element.';
$string['revertproc'] = 'Tilbakestill prosessmodifikasjon.';
$string['rightmargin'] = 'Høyre marg';
$string['rightmargin_help'] = 'Dette er høyre marg på PDF-filen i mm.';
$string['save'] = 'Lagre';
$string['saveandclose'] = 'Lagre og lukk';
$string['saveandcontinue'] = 'Lagre og fortsette';
$string['savechangespreview'] = 'Lagre endringer og forhåndsvisning';
$string['savetemplate'] = 'Lagre mal';
$string['searchcohorts:desc'] = 'Kohorter vil bli søkt etter følgende felt:<ul><li>Navn</li><li>ID-nummer</li><li>Beskrivelse</li></ul>';
$string['searchcourses:desc'] = 'Kursene vil bli søkt etter følgende felt:<ul><li>Kort navn</li><li>Fullt navn</li><li>ID-nummer</li></ul>';
$string['select:logo'] = 'Velg mallogo';
$string['select:logo:desc'] = 'Velg en mallogo.<br/>Dette vil bare bli brukt når en PDF vil bli generert for kuponger.';
$string['select:logo_help'] = 'Velg en mallogo.<br/>Dette vil bare bli brukt når en PDF vil bli generert for kuponger.';
$string['separatepdfs'] = 'Generer separate PDF-filer';
$string['setprotection'] = 'Sett beskyttelse';
$string['setprotection_help'] = 'Velg handlingene du vil hindre brukere i å utføre på dette sertifikatet.';
$string['showform-amount'] = 'Jeg ønsker å opprette en vilkårlig mengde kuponger';
$string['showform-csv'] = 'Jeg vil opprette kuponger ved hjelp av en CSV med mottakere';
$string['showform-manual'] = 'Jeg vil manuelt konfigurere mottakerne';
$string['showposxy'] = 'Vis posisjon X og Y';
$string['showposxy_desc'] = 'Dette vil vise X- og Y-posisjonen når du redigerer et element, slik at brukeren kan spesifisere plasseringen nøyaktig.

Dette er ikke nødvendig hvis du planlegger å bare bruke dra og slipp-grensesnittet for dette formålet.';
$string['signup:login'] = 'Jeg har allerede en konto og ønsker å logge inn';
$string['signup:success'] = 'Du har registrert deg og vil nå bli omdirigert til innloggingssiden.<br/>
Vennligst valider at du faktisk har fått tilgang til kurset etter innlogging.';
$string['sourcecohort'] = 'Fra kohort';
$string['sourcecourse'] = 'Fra kurs';
$string['sourceitem'] = 'Fra element';
$string['str:coursegroupings:add'] = 'Legg til kursgruppering';
$string['str:inputhelp'] = 'Skriv inn kupongkoden du har fått, i feltet nedenfor for å få tilgang til kursene.';
$string['str:mandatory'] = 'Obligatorisk';
$string['str:optional'] = 'Valgfritt';
$string['str:request:add'] = 'Bestill kuponger';
$string['str:request:adduser'] = 'Legg til bruker';
$string['str:request:cohortcoupons'] = 'Be om kohortkuponger';
$string['str:request:coursecoupons'] = 'Be om kurskuponger';
$string['str:request:details'] = 'Min forespørsel detaljer';
$string['str:signuphelp'] = 'Bruk lenken nedenfor for å opprette en ny konto <i>med</i> en kupongkode hvis du har mottatt en, men har ingen aktiv konto ennå';
$string['success:coupon_used'] = 'Kupongen er løst inn. Du har nå tilgang til kursene.';
$string['success:template:delete'] = 'Mal slettet';
$string['success:template:duplicate'] = 'Mal duplisert';
$string['success:uploadimage'] = 'Ditt nye kupongbilde er lastet opp.';
$string['systemimage'] = 'Nettstedets bilde: {$a}';
$string['tab:apidocs'] = 'API-dokumentasjon';
$string['tab:cleaner'] = 'Opprydding';
$string['tab:cpmycoupons'] = 'Mine kuponger';
$string['tab:downloadbatchlist'] = 'Batcharkiv';
$string['tab:errors'] = 'Feilrapporter';
$string['tab:listrequests'] = 'Mine forespørsler';
$string['tab:maillog'] = 'E-postlogg';
$string['tab:personalcoupons'] = 'Personlige kuponger';
$string['tab:report'] = 'Fremdriftsrapport';
$string['tab:requests'] = 'Kupongforespørsler';
$string['tab:requestusers'] = 'Kupongforespørsel brukere';
$string['tab:unused'] = 'Ubrukte kuponger';
$string['tab:used'] = 'Brukte kuponger';
$string['tab:wzcoupongroupings'] = 'Administrer kursgrupperinger';
$string['tab:wzcouponimage'] = 'Malbilde';
$string['tab:wzcoupons'] = 'Generer kupong(er)';
$string['targetcohort'] = 'Til kohort';
$string['targetcourse'] = 'Til kurs';
$string['targetitem'] = 'Til artikkel';
$string['task:cleanup'] = 'Rydde opp ubrukte gamle kuponger';
$string['task:sendcoupons'] = 'Send planlagte kuponger';
$string['task:unenrolcohorts'] = 'Fjern utløpte kupongregistreringer fra kohorter';
$string['tasksettings'] = 'Oppgaveinnstillinger';
$string['tasksettings_desc'] = '';
$string['template'] = 'Mal';
$string['templatename'] = 'Malnavn';
$string['templatenameexists'] = 'Det malnavnet er for øyeblikket i bruk, vennligst velg et annet.';
$string['templates'] = 'Maler';
$string['templatesettings'] = 'Malinnstillinger';
$string['text'] = 'Tekst';
$string['text_help'] = 'Dette er teksten som vises i PDF-filen.';
$string['textsettings'] = 'Tekstinnstillinger';
$string['textsettings_desc'] = 'Her kan du konfigurere egendefinerte tekster som skal vises av ulike veiviserskjermer for kuponggeneratoren';
$string['th:action'] = 'Handling(er)';
$string['th:batchid'] = 'Parti';
$string['th:handedoutto'] = 'Utlevert til';
$string['edithandoutlastchanged'] = 'Rediger mottaker — Sist endret: {$a}';
$string['th:handedouttolastmodified'] = 'Mottaker sist endret';
$string['privacy:metadata:block_coupon:handedoutto'] = 'Mottakeren som kupongens eier har oppgitt ved utleveringen.';
$string['th:claimedon'] = 'Løst inn den';
$string['th:cohorts'] = 'Kohort';
$string['th:course'] = 'Kurs';
$string['th:enrolperiod'] = 'Påmeldingsperiode';
$string['th:for_user_email'] = 'Planlagt for';
$string['th:fullname'] = 'Fullnavn';
$string['th:groups'] = 'Gruppe(r)';
$string['th:immediately'] = 'Umiddelbart';
$string['th:issend'] = 'Sendt?';
$string['th:owner'] = 'Eier';
$string['th:roleid'] = 'Rolle';
$string['th:senddate'] = 'Sende dato';
$string['th:submission_code'] = 'Abonnementskode';
$string['th:tid'] = 'Tid ID';
$string['th:timecreated'] = 'Opprettet på';
$string['th:usedby'] = 'Påstått av';
$string['timeafter'] = 'Opprettet etter';
$string['timebefore'] = 'Opprettet før';
$string['topcenter'] = 'Senter';
$string['topleft'] = 'Øverst venstre';
$string['topright'] = 'Øverst til høyre';
$string['type'] = 'Type';
$string['unlimited_access'] = 'ubegrenset';
$string['uploadimage'] = 'Last opp bilde';
$string['uploadimagedesc'] = 'Denne lenken vil ta deg til en ny skjerm hvor du vil kunne laste opp bilder.
Denne metoden vil være tilgjengelig på hele nettstedet ditt for alle brukere som kan opprette et sertifikat.';
$string['url:api_docs'] = 'API Dokumentasjon';
$string['url:couponsignup'] = 'Registrer deg med en kupongkode';
$string['url:generate_coupons'] = 'Generer Kupong';
$string['url:input_coupon'] = 'Input Kupong';
$string['url:managelogos'] = 'Administrer kupongbilder';
$string['url:uploadimage'] = 'Endre kupongbilde';
$string['url:view_reports'] = 'Se rapporter';
$string['url:view_unused_coupons'] = 'Se ubrukte kuponger';
$string['userconfig:allowselectenrolperiod'] = 'Tillat valg av innmeldingsperiode';
$string['userconfig:allowselectlogo'] = 'Tillat valg av kuponglogo';
$string['userconfig:allowselectqr'] = 'Tillat valg av QR-kode inkludering';
$string['userconfig:allowselectrole'] = 'Tillat valg av rolle';
$string['userconfig:allowselectseperatepdf'] = 'Tillat valg av evne til å generere separate PDF-filer';
$string['userconfig:default'] = 'Standardinnstilling';
$string['userconfig:renderqrcode:default'] = 'Aktiver inkludering av QR-kode som standard';
$string['userconfig:seperatepdf:default'] = 'Aktiver generering av separate PDF-filer som standard';
$string['userdateformat'] = 'Datoformat for bruker';
$string['userlanguage'] = 'Bruk brukerinnstillinger';
$string['userlanguage_help'] = 'Du kan tvinge språket i malen til å overstyre brukerens språkinnstillinger.';
$string['usetype'] = 'PDF- metode';
$string['view:api:heading'] = 'Kupong API';
$string['view:api:title'] = 'Kupong API';
$string['view:api_docs:heading'] = 'Dokumentasjon for kupong-API-et';
$string['view:api_docs:title'] = 'Dokumentasjon for kupong-API-et';
$string['view:cleanup:heading'] = 'Rene kuponger';
$string['view:cleanup:title'] = 'Rene kuponger';
$string['view:coursegroupings:admin:heading'] = 'Administrer kursgrupperinger';
$string['view:coursegroupings:admin:title'] = 'Kursgrupperinger';
$string['view:download:heading'] = 'Last ned kupongene dine';
$string['view:download:title'] = 'Last ned kuponger';
$string['view:downloadbatches:title'] = 'Nedlastbare batcharkiver';
$string['view:errorreport:heading'] = 'Rapport - Kupongfeil';
$string['view:errorreport:title'] = 'Rapport - Kupongfeil';
$string['view:extendenrolment:heading'] = 'Kupong: påmeldingsutvidelser';
$string['view:extendenrolment:title'] = 'Kupong: påmeldingsutvidelser';
$string['view:extendenrolment_step1:heading'] = 'Utvid påmelding: velg emne(r)';
$string['view:extendenrolment_step1:title'] = 'Utvid påmelding: velg emne(r)';
$string['view:extendenrolment_step2:heading'] = 'Utvid påmeldinger: velg brukere';
$string['view:extendenrolment_step2:title'] = 'Utvid påmeldinger: velg brukere';
$string['view:extendenrolment_step3:heading'] = 'Utvid påmelding: bekreft';
$string['view:extendenrolment_step3:title'] = 'Utvid påmelding: bekreft';
$string['view:generate_coupon:heading'] = 'Generer Kupong';
$string['view:generate_coupon:title'] = 'Generer Kupong';
$string['view:generator:cohort:heading'] = 'Generer kohort kupong(er)';
$string['view:generator:cohort:title'] = 'Generer kohort kupong(er)';
$string['view:generator:course:heading'] = 'Generer kurskupong(er)';
$string['view:generator:course:title'] = 'Generer kurskupong(er)';
$string['view:generator:coursegroupings:heading'] = 'Generer kuponger for kursgruppering(er)';
$string['view:generator:coursegroupings:title'] = 'coursegrouping kupong generator';
$string['view:index.php:title'] = 'Kuponggenerator';
$string['view:input_coupon:heading'] = 'Skriv inn kupongkode';
$string['view:input_coupon:title'] = 'Skriv inn kupongkode';
$string['view:mailtemplates'] = 'E-postmaler';
$string['view:reports-editlog:heading'] = 'Rediger logg';
$string['view:reports-editlog:title'] = 'Rediger logg';
$string['view:reports-maillog:heading'] = 'E-postlogg';
$string['view:reports-maillog:title'] = 'E-postlogg';
$string['view:reports-personal:heading'] = 'Rapporter - Personlige kuponger';
$string['view:reports-personal:title'] = 'Rapporter - Personlige kuponger';
$string['view:reports-unused:heading'] = 'Rapport - Ubrukte kuponger';
$string['view:reports-unused:title'] = 'Rapport - Ubrukte kuponger';
$string['view:reports-used:heading'] = 'Rapporter - Brukte kuponger';
$string['view:reports-used:title'] = 'Rapporter - Brukte kuponger';
$string['view:reports:heading'] = 'Rapport – kupongbasert framdrift';
$string['view:reports:title'] = 'Rapport – kupongbasert framdrift';
$string['view:request:heading'] = 'Bestill kuponger';
$string['view:request:title'] = 'Bestill kuponger';
$string['view:requests:admin:heading'] = 'Kupongforespørsel administrasjon';
$string['view:requests:admin:title'] = 'Kupongforespørsel administrasjon';
$string['view:selectcourses:heading'] = 'Velg kurs(er) for å melde deg på';
$string['view:selectcourses:title'] = 'Velg kurs';
$string['view:uploadimage:heading'] = 'Last opp en ny kupongbakgrunn';
$string['view:uploadimage:title'] = 'Last opp kupongbakgrunn';
$string['view:userrequest:heading'] = 'Mine kupongforespørsler';
$string['view:userrequest:title'] = 'Mine kupongforespørsler';
$string['width'] = 'Bredde';
$string['width_help'] = 'Bredden på PDF-siden i mm. Et A4-ark er 210 mm bredt, mens Letter-formatet er 216 mm bredt.';
$string['with-names'] = 'Med følgende navn eller identifikatorer';
$string['withselectedcoupons'] = 'Med utvalgte kuponger';
