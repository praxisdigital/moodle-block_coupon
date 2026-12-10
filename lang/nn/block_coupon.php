<?php
// SPDX-License-Identifier: GPL-3.0-or-later

$string['action:coupon:delete'] = 'Slett kupong';
$string['action:coupon:delete:confirm'] = 'Er du sikker på at du vil sletta denne kupongen? Dette kan ikkje angrast!';
$string['action:coursegrouping:delete'] = 'Slett gruppering';
$string['action:coursegrouping:details'] = 'Vis grupperingsdetaljar';
$string['action:coursegrouping:edit'] = 'Rediger gruppering';
$string['action:error:delete'] = 'Slettefeil';
$string['addcohortstoexisting'] = 'Legg til kohortar i kupongen? Viss ikkje kryssa av, vert gamle kohortar kopla frå først.';
$string['addcoursestoexisting'] = 'Legg til emner i kupongen. Dersom ikkje kryssa av, vert gamle emner kopla frå først.';
$string['addelement'] = 'Legg til element';
$string['addpage'] = 'Legg til side';
$string['affecteditems'] = 'Tal på råka element';
$string['aligncenter'] = 'Sentrert';
$string['alignleft'] = 'Venstrejustering';
$string['alignment'] = 'Justering';
$string['alignment_help'] = 'Denne eigenskapen set den vassrette justeringa av elementet. Somme element støttar kanskje ikkje denne innstillinga, medan andre kan ha ulik åtferd.';
$string['alignright'] = 'Høgre justering';
$string['alphachannel'] = 'Alfakanal';
$string['alphachannel_help'] = 'Denne verdien bestemmer kor gjennomsiktig biletet er. Du kan setja alfakanalen frå 0 (heilt gjennomsiktig) til 1 (heilt ugjennomsiktig).';
$string['and'] = 'og';
$string['batchidselect'] = 'Parti-ID';
$string['mybatchidselect'] = 'Min parti-ID';
$string['blockname'] = 'Kupong';
$string['button:continue'] = 'Hald fram';
$string['button:next'] = 'Neste';
$string['button:save'] = 'Generer kupongar';
$string['button:submit_coupon_code'] = 'Løys inn kupong';
$string['capitals'] = 'Store bokstavar/store bokstavar';
$string['choose:courses:explain'] = 'Vel emnene du ønskjer å melde deg på nedanfor.<br/>
Denne kupongen lèt deg velja {$a->maxamount} kurs.';
$string['claimee'] = 'Brukaren som løyste inn kupongen';
$string['claimworkflow1_help'] = '1: Opphavleg arbeidsflyt. Kupongar vert alltid gjort krav på eller avvist. Dersom eit krav skulle oppstå, vil kupongkoden verta gjort utilgjengeleg.';
$string['claimworkflow2_help'] = '2: Utvida arbeidsflyt: kupongar vert av og til gjort krav på. Dersom ein brukar prøver å gjera krav på ein kurskupong med eitt eller fleire kurs, og brukaren allereie er registrert i alle lenkja kurs,
kravet vil ikkje verta ferdig og kupongkoden vil fortsetja å brukast.';
$string['claimworkflow:1'] = 'Standard (opphavleg)';
$string['claimworkflow:2'] = 'Utvida (kupongkodar kan bli tilgjengelege igjen)';
$string['cleanup:confirm:confirmmessage'] = 'Ja, eg vil sletta kupongane med desse vala';
$string['cleanup:confirm:header'] = 'Stadfest følgjande oppryddingsval';
$string['clientref'] = 'Klientreferanse';
$string['request:batchname'] = 'Partinamn';
$string['request:batchname:invalid'] = 'Partinamn kan ikkje innehalde skråstrekar (/), omvende skråstrekar (\\) eller kontrollteikn.';
$string['request:batchname:toolong'] = 'Partinamn kan ha høgst {$a} teikn.';
$string['request:batchname:plaintext'] = 'Skriv inn partinamnet som rein tekst.';
$string['request:accept:batchname'] = 'Førespurnaden er godkjend. Endeleg parti-ID: {$a}';
$string['request:accept:deliveryfailed'] = 'Kupongane i parti {$a} kunne ikkje sendast på e-post. Du kan prøve igjen under Mislykka leveringar.';
$string['request:delivery:busy'] = 'Førespurnaden blir allereie handsama. Prøv igjen etter at sida er oppdatert.';
$string['request:delivery:failedlist'] = 'Mislykka leveringar';
$string['request:delivery:notpending'] = 'Det er inga levering å prøve på nytt for denne førespurnaden.';
$string['request:delivery:resend'] = 'Send kupongane på nytt';
$string['request:delivery:resent'] = 'Kupongane er sende. Endeleg parti-ID: {$a}';
$string['request:delivery:unavailable'] = 'Kupongane kan ikkje sendast på nytt fordi det opphavlege partiet eller mottakaren ikkje lenger er tilgjengeleg.';
$string['privacy:metadata:block_coupon_requests:deliverydata'] = 'Opphavlege kupong-ID-ar og godkjenningsmeldinga som blir lagra til leveringa lukkast';
$string['privacy:metadata:block_coupon_requests:batchname'] = 'Partinamnet som den som sende førespurnaden, oppgav';
$string['privacy:metadata:block_coupon:batchid'] = 'Den endelege parti-ID-en til kupongen';
$string['th:displaybatchname'] = 'Partinamn';
$string['close'] = 'Lukk';
$string['cohort'] = 'kohort';
$string['cohortcouponsettings'] = 'Innstillingar for kohortkupongar';
$string['cohortcouponsettings_help'] = 'Denne delen er for innstillingar spesielt knytt til kohortkupongar';
$string['combinedpdf'] = 'Lag ein PDF';
$string['confirm:cohortinfo'] = 'Kohortinformasjon';
$string['confirm:coursegroupinginfo'] = 'Info om banegruppering';
$string['confirm:courseinfo'] = 'Baneinfo';
$string['confirm_coupons_sent_body'] = '
Hei,<br /><br />

Alle kupongane du oppretta {$a->timecreated}, er sende.<br /><br />

Med venleg helsing<br /><br />

Moodle-administratoren';
$string['confirm_coupons_sent_subject'] = 'Alle kupongane er sendt';
$string['copy'] = 'Kopier';
$string['coupon:addinstance'] = 'Legg til ein ny kupongblokk';
$string['coupon:administration'] = 'Administrer kupongblokka';
$string['coupon:claim:wronguser'] = 'Denne personlege kupongen er <i>ikkje</i> meint for deg.';
$string['coupon:cleanup:heading'] = 'Rens kupongar';
$string['coupon:cleanup:info'] = 'Bruk dette skjemaet til å velje kva for kupongar som skal slettast frå systemet.<br/>
<b>Åtvaring:</b> Dette vil <i>slette</i> kupongar frå systemet. Når oppryddinga er ferdig, kan dei ikkje gjenopprettast.';
$string['coupon:coursegrouping:heading'] = 'Set opp emnegruppering';
$string['coupon:deleted'] = 'Kupongen er sletta';
$string['coupon:expirationmethod'] = 'Utløpsmetode';
$string['coupon:expirationmethod_help'] = 'Utløpsmetoden viser korleis utløpa for dei genererte kupongane vert brukt.<br/>
Desse vala er tilgjengelege:<ul>
<li>Inga: kupongane går ut</li>
<li>Dato: Vel utløpsdato</li>
<li>Lengd: Kupongane går ut etter oppgjeven tid (i forhold til opprettingsdatoen)</li>
</ul>
Ver oppmerksom på at utgåtte kupongar vil fjernast automatisk når utvidingsdatoen er passert.
Ingen historikk eller arkivering vil verta gjort (med andre ord: fullstendig sletting utan moglegheit for å få dei fjerna oppføringane gjenoppretta).
';
$string['coupon:expiresat'] = 'Kupongane går ut kl.';
$string['coupon:expiresin'] = 'Kupongane går ut etter';
$string['coupon:extendenrol'] = 'Utvidingskupongar for påmelding';
$string['coupon:extendenrolments'] = 'Opprett kupongar for å utvida emneregistreringar';
$string['coupon:extenrol:summary'] = 'Kupongtype: {$a->coupontype}<br/>
Mengde kupongar som skal genereras: {$a->amount}<br/>
Bakgrunn brukt til å laga kupongar: {$a->logo}<br/>
Kupongar laga av: {$a->owner}<br/>
Vald(e) bane(r): {$a->courses}<br/>
Utvidingsperiode: {$a->duration}<br/>
Send kupong(ar) den: {$a->senddate}<br/>
Send kupongar til: {$a->recipient}<br/><br/>
E-post-kropp: {$a->emailbody}<br/>
';
$string['coupon:generatecoupons'] = 'Opprett ein ny kupong';
$string['coupon:generator:processing'] = 'Lagar kupongar. Vent litt, denne sida vil automatisk oppdatera.';
$string['coupon:inputcoupons'] = 'Bruk ein kupong for å abonnera';
$string['coupon:myaddinstance'] = 'Legg til ein ny kupongblokk på My Moodle-sida';
$string['coupon:send:fail'] = 'Sending av e-post feila! Årsak: {$a}';
$string['coupon:senddate:instant'] = 'Øyeblikkleg';
$string['coupon:timeframe'] = 'Type';
$string['coupon:type'] = 'Type';
$string['coupon:type:all'] = 'Alle';
$string['coupon:type:cohort'] = 'Innmelding i kohort';
$string['coupon:type:course'] = 'Kurspåmelding';
$string['coupon:type:coursegrouping'] = 'Påmelding til kursgruppering';
$string['coupon:type:enrolext'] = 'Forlenging av påmelding';
$string['coupon:used'] = 'Fjerning';
$string['coupon:used:all'] = 'Alle kupongane';
$string['coupon:used:no'] = 'Berre ubrukte kupongar';
$string['coupon:used:yes'] = 'Berre brukte kupongar';
$string['coupon:user:heading'] = 'Brukaroppsett for {$a->firstname} {$a->lastname}';
$string['coupon:user:info'] = 'Bruk skjemaet under for å setja opp val og tilgjengelege emne som denne bruken kan be om kupongar for';
$string['coupon:viewallreports'] = 'Vis kupongrapportar (for alle kupongane)';
$string['coupon:viewreports'] = 'Vis kupongrapportar for mine kupongar';
$string['coupon_mail_content'] = '<p>Hei {$a->fullname},</p>
<p>Du får denne meldinga fordi det er generert nye kupongar.<br/>
Du kan laste ned kupongane frå læringsplattforma.<br /><br />
Klikk på {$a->downloadlink} for å hente kupongane dine.</p>
<p>Med venleg helsing<br /><br />
{$a->signoff}</p>';
$string['coupon_mail_csv_content'] = '
Kjære ##to_gender## ##to_name##,<br /><br />

Du har nyleg vore påmeldt til opplæringa vår ##course_fullnames##.
Under kurset har du tilgang til vårt nettbaserte læringsmiljø: ##site_name##.<br /><br />

I dette miljøet vil du, utanom kursmaterialet, ha høve til å knyte nettverk med medstudentar.
Kurset startar med ei rekkje førebuingsoppgåver, vi ber om å få sjå på dei
senest tre arbeidsdagar før kurset startar.
Både du og læraren kan då på ein anstendig måte forbere seg til kurset.<br /><br />

Alle kursmaterial vil vere tilgjengelege for deg, aller sist 4 dagar før kurset startar.
Det kan alltid henda at læraren ber om at ekstra materiell vert lagt til på eit seinare tidspunkt, til dømes
etter ei fysisk økt. Dersom dette skjer, vil du vera tilbøyleg til å sjå dette i læringsmiljøet
Under møte vil du ikkje få noko trykt undervisningsmateriale, vi råder deg til å ta med ein bærbar datamaskin og/eller nettbrett.<br /><br />

Kupongkoden du treng for å registrera deg er: ##submission_code##<br/><br/>

Denne kupongen er personleg og unik, og gjev tilgang til aktuelle kurs for utdanninga di.
Les instruksjonane på kupongen nøye.<br /><br />

Har du spørsmål om oppretting av konto eller finn andre problem, kan du ta kontakt med helpdesk.
Informasjon kan ein finna på ut Læringsmiljø.
Når ingen er tilgjengeleg for å svara på spørsmålet ditt, legg namn, e-postadresse og telefonnummer bak deg, og vi vil komme tilbake til deg som
så snart som mogleg.<br /><br />

Vi ønskjer deg lukke til med kurset.<br /><br />

Med venleg helsing,<br /><br />

##site_name##';
$string['coupon_mail_csv_content_cohorts'] = '
Kjære ##to_gender## ##to_name##,<br /><br />

Du har nyleg blitt meld på kurset vårt **SET INN KURSNAMN HER**.
Under kurset har du tilgang til vårt nettbaserte læringsmiljø: ##site_name##.<br /><br />

I dette miljøet vil du, utanom kursmaterialet, ha høve til å knyte nettverk med medstudentar.
Kurset startar med ei rekkje førebuingsoppgåver, vi ber om å få sjå på dei
senest tre arbeidsdagar før kurset startar.
Både du og læraren kan då på ein anstendig måte forbere seg til kurset.<br /><br />

Alle kursmaterial vil vere tilgjengelege for deg, aller sist 4 dagar før kurset startar.
Det kan alltid henda at læraren ber om at ekstra materiell vert lagt til på eit seinare tidspunkt, til dømes
etter ei fysisk økt. Dersom dette skjer, vil du vera tilbøyleg til å sjå dette i læringsmiljøet
Under møte vil du ikkje få noko trykt undervisningsmateriale, vi råder deg til å ta med ein bærbar datamaskin og/eller nettbrett.<br /><br />

Kupongkoden du treng for å registrera deg er: ##submission_code##<br/><br/>

Denne kupongen er personleg og unik, og gjev tilgang til aktuelle kurs for utdanninga di.
Les instruksjonane på kupongen nøye.<br /><br />

Har du spørsmål om oppretting av konto eller finn andre problem, kan du ta kontakt med helpdesk.
Du kan finne informasjon om læringsmiljøet vårt.
Når ingen er tilgjengeleg for å svara på spørsmålet ditt, legg namn, e-postadresse og telefonnummer bak deg, og vi vil komme tilbake til deg som
så snart som mogleg.<br /><br />

Vi ønskjer deg lukke til med kurset.<br /><br />

Med venleg helsing,<br /><br />

##site_name##';
$string['coupon_mail_extend_content'] = 'Kjære ##to_gender## ##to_name##,<br /><br />

Du har vore innskriven til vår opplæring ##course_fullnames## og har fått innvilga og utvida.
Du har allereie tilgang til vårt nettbaserte læringsmiljø: ##site_name##.<br /><br />
Din utviding er ##extensionperiod##.<br /><br />

Du finn kupongen for å utvida tilgangen til emnet vedlagt. Denne kupongen er personleg og unik, og utvidar tilgangen til dei aktuelle kursene for utdanninga di.
Les instruksjonane på kupongen nøye.<br /><br />

Har du spørsmål om problem kan du ta kontakt med helpdesk.
Du kan finne informasjon om læringsmiljøet vårt.
Når ingen er tilgjengeleg for å svara på spørsmålet ditt, legg namn, e-postadresse og telefonnummer bak deg, og vi vil komme tilbake til deg som
så snart som mogleg.<br /><br />

Med venleg helsing,<br /><br />

##site_name##';
$string['coupon_mail_subject'] = 'Moodle-kupong generert';
$string['coupon_notification_content'] = '<p>Kupongen/kupongane du førespurde har vorte laga<br/>
Du skal ha motteken ein e-post med lenkje til å lasta ned dei genererte kupongane.<br/>
Du kan også velja å lasta ned kupongane dine direkte ved å klikka på {$a->downloadlink}</p>
';
$string['coupon_notification_subject'] = 'Genererte kupongar!';
$string['coupon_recipients_desc'] = 'Den opplasta CSV-fila må innehalde kolonnane E-mail, Gender, Name, i valfri rekkjefølgje.<br/>
Det blir oppretta ein kupong for kvar person i fila, og kupongen blir send til personen på e-post.<br/>
Kupongane blir oppretta av ei bakgrunnsoppgåve, så det skjer <i>ikkje</i> med ein gong.
Det kan ta tid å opprette kupongane, særleg om fila inneheld mange brukarar.';
$string['coupons:cleaned'] = 'Til saman {$a} kupongar har vorte reinsa / fjerna';
$string['coupons:deleted:partial'] = '{$a->r} av {$a->n} kupongar vart ikkje fjerna på grunn av at dei var knytte til ein person.';
$string['coupons:deleted:success'] = 'Kupongar fjerna';
$string['coupons_generated'] = '<p>Din(e) kupong(ar) er generert.<br/>
Du skal ha motteken ein e-post med lenkje til å lasta ned dei genererte kupongane.<br/>
Du kan òg velja å lasta ned kupongane dine direkte ved å klikka på {$a}.</p>';
$string['coupons_generated_codes_only'] = '<p>Din(e) kupongkode(r) er generert.<br/>
Fordi du har valt å berre laga kodane, vil du ikkje motta ein e-post<br/>
Du kan bruka oversikta over (u)brukte kupongar med eit bestemt filter på batch-ID-en for å lasta ned ei oversikt over dei genererte kodene.</p>';
$string['coupons_ready_to_send'] = 'Kupongen(e) din(e) er generert/har blitt sendt og vil verta sendt på den oppgjevne datoen.<br />
 Du vil få ei stadfesting på e-post når alle kupongane er sendt.';
$string['coupons_sent'] = 'Kupongane dine er genererte. Innen fleire minutt vil du motta ein e-post med kupongane i vedlegga.';
$string['course'] = 'kurs';
$string['coursecouponsettings'] = 'Innstillingar for banekupong';
$string['coursecouponsettings_help'] = 'Denne delen er for innstillingar som er spesielt knytta til kurskupongar';
$string['coursegrouping'] = 'Gruppering av bane';
$string['coursegrouping-details'] = 'Detaljar om banegruppering';
$string['courseimage'] = 'Kursbilete: {$a}';
$string['coursenaming'] = 'Banenamn';
$string['coursenaming_help'] = 'Denne innstillinga viser om vi brukar kortnamn eller fullnamn';
$string['crcohorts'] = 'Valbar kohort';
$string['crcohorts_help'] = 'Vel kohortar her som ein førespurnadsbrukar kan be om kupongar for.<br/>
Ver oppmerksom på kva som er sett opp her! Å setja kohortar tyder at førespurnaden brukaren kan be om å få genererte kohortkupongar.<br/>
';
$string['createtemplate'] = 'Lag mal';
$string['currentdate'] = 'Gjeldande dato';
$string['dateformat'] = 'Datoformat';
$string['dateformat_help'] = 'Dette er formatet på datoen som vert vist';
$string['dateitem'] = 'Datoelement';
$string['dateitem_help'] = 'Dette vil vera datoen som vert skriven ut på malen';
$string['days_access'] = '{$a} dagar med';
$string['default-coupon-page-template-botleft'] = '<ol>
<li>Opprett ein konto på {site_url}</li>
<li>Du får ein e-post med ei stadfestingslenkje. Klikk på lenkja for å aktivere kontoen din.</li>
<li>Skriv inn kupongkoden din i kupongblokka i Moodle.</li>
<li>Lukke til med kurset!</li>
</ol>';
$string['default-coupon-page-template-botright'] = '<ol>
<li>Logg inn på {site_url}</li>
<li>Skriv inn kupongkoden din i kupongblokka i Moodle.</li>
<li>Lukke til med kurset!</li>
</ol>';
$string['default-coupon-page-template-main'] = 'Med denne kupongen kan du aktivere tilgang til desse læringsmodulane:<br/>
{courses} ({role})<br/><br/>
Du har tilgang til modulen i {accesstime}.<br/><br/>
Bruk denne kupongkoden for å aktivere tilgangen:<br/>
{coupon_code}';
$string['delete:coursegrouping:confirmmessage'] = 'Eg vil sletta denne emnegrupperinga';
$string['delete:coursegrouping:header'] = 'Stadfest sletting av emnegruppering';
$string['delete:coursegrouping:successmsg'] = 'Sletting av emnegruppering fullførd';
$string['delete:request:confirmmessage'] = 'Eg vil sletta denne førespurnaden';
$string['delete:request:description'] = 'todo: skal vera teiknbar/malbasert';
$string['delete:request:header'] = 'Slett kupongførespurnaden min';
$string['delete:request:title'] = 'Slett kupongførespurnaden min';
$string['delete:requestuser:confirmmessage'] = 'Ja, eg vil sletta denne brukaren';
$string['delete:requestuser:description'] = 'Dette vil sletta muligheten til å be om kupongar til brukaren <b>{$a->firstname} {$a->lastname}</b>.<br/>
Prosessen er irreversibel, men du kan alltid endra denne brukaren ved å endra han eller henne til dei tillatne brukarane.';
$string['delete:requestuser:header'] = 'Slett kupongførespurnadsbrukar';
$string['delete:requestuser:notfound'] = 'Fann ikkje brukaren som har tilgang til å be om kupongar. Lenkja kan vere utdatert.';
$string['deletecertpage'] = 'Slett side';
$string['deleteconfirm'] = 'Slett stadfesting';
$string['deletecoupons'] = 'Slett kupongar';
$string['deletecouponsconfirm'] = 'Du vil no fjerna fleire kupongar. Vit at denne øydeleggjande handlinga ikkje kan angrast.<br/>Er du sikker på at du vil fortsette?';
$string['deleteelement'] = 'Slett element';
$string['deleteelementconfirm'] = 'Er du sikker på at du vil sletta dette elementet?';
$string['deleteissuedcertificates'] = 'Slett utferda sertifikat';
$string['deletepageconfirm'] = 'Er du sikker på at du vil slette denne sida?';
$string['deletetemplateconfirm'] = 'Er du sikker på at du vil slette denne malen?';
$string['description'] = 'Skildring';
$string['download-sample-csv'] = 'Last ned prøve-CSV-fil';
$string['downloadcoupons:buttontext'] = 'Klikk her for å starta nedlastinga';
$string['downloadcoupons:text'] = '<div>Du kan lasta ned kupongane dine ved å klikka på lenkja nedanfor.<br/>
Legg merke til at du berre kan lasta ned dette arkivet eller denne PDF-en <i>ein gong</i><br/>
Så snart du har lasta ned den tilhøyrande fila <i>vil</i> vert sletta.<br/>
{$a}
</div>';
$string['duplicate'] = 'Dupliser';
$string['duplicateconfirm'] = 'Duplisert stadfesting';
$string['duplicatetemplateconfirm'] = 'Er du sikker på at du vil kopiera denne malen?';
$string['editcohortcoupon:add:desc'] = 'Legg til desse kohortane i denne kupongen';
$string['editcohortcoupon:known'] = 'Eksisterande kupongkohortar';
$string['editcohortcoupon:known:desc'] = 'Fjern merkinga av eksisterande kohortar for denne kupongen som ikkje skal haldast';
$string['editcohorts'] = 'Rediger kupongkohortar';
$string['editcoursecoupon:add:desc'] = 'Legg til desse emnene i denne kupongen';
$string['editcoursecoupon:known'] = 'Eksisterande kupongkurs';
$string['editcoursecoupon:known:desc'] = 'Fjern merkinga av eksisterande emne for denne kupongen som ikkje skal haldast';
$string['editcourses'] = 'Rediger kupongkurs';
$string['editelement'] = 'Rediger element';
$string['edittemplate'] = 'Rediger mal';
$string['element:bgimage'] = 'Bakgrunnsbilde';
$string['element:border'] = 'Kant';
$string['element:code'] = 'Kupongkode';
$string['element:cohort'] = 'Samhort name(s)';
$string['element:course'] = 'Banenamn';
$string['element:date'] = 'Dato';
$string['element:image'] = 'Bilete';
$string['element:personname'] = 'Namn (person)';
$string['element:qrcode'] = 'QR-kode';
$string['element:text'] = 'Tekst';
$string['element:text:templatevars'] = 'Definer tekstblokka under. Du kan bruka desse valfrie malvariablane:{$a}';
$string['elementheight'] = 'Høgd';
$string['elementheight_help'] = 'Oppgje høgda på elementet. Dersom «0» er tillat, vert det automatisk rekna ut.';
$string['elementname'] = 'Elementnamn';
$string['elementname_help'] = 'Dette vil vera namnet som vert brukt til å identifisera dette elementet når du redigerer eit sertifikat. Merk: dette vil ikkje verta vist i PDF-filen.';
$string['elementplugins'] = 'Tillegg for element';
$string['elements'] = 'Element';
$string['elements_help'] = 'Dette er lista over element som vert viste på sertifikatet.

Merk: Elementa vert teikna i denne rekkefølgja. Rekkjefølgja kan endrast ved å bruka pilane ved sidan av kvart element.';
$string['elementwidth'] = 'Breidde';
$string['elementwidth_help'] = 'Oppgje breidda på elementet. Dersom «0» er tillat, vert det automatisk rekna ut.';
$string['email:templatevars'] = 'Definer e-postinnhaldet ditt nedanfor. Du kan bruka desse valfrie malvariablane:{$a}';
$string['emailbody'] = 'E-post-kropp';
$string['enrolperiod:extension'] = 'for lengda {$a}';
$string['enrolperiod:indefinite'] = '<i>Ubestemt</i>';
$string['err:batchid'] = 'Partinamnet er allereie i bruk. Vel eit anna namn, eller lat feltet stå tomt.';
$string['err:bulkaction:typ:diff:msg'] = 'Bulkhandlinga kan ikkje fullførast på grunn av at dei valde kupongane har ulike typar.<br/>Dette skjer når nokre av dei valde kupongane har kursoppgåver, medan nokre av dei andre kupongane har kohortoppgåver.';
$string['err:bulkaction:typ:diff:title'] = 'Klarte ikkje fullføra handlinga';
$string['err:choose:atleastone'] = 'Vel eit emne';
$string['err:choose:maxamount'] = 'Du har berre lov til å velja totalt {$a} emne';
$string['err:codesize:left'] = 'Feil i kodestorleik: for {$a->want} kupongar med {$a->size} teikn har vi {$a->left} plassar att (gjeven dei noverande teiknvala)';
$string['err:coupon:editcohorts:nclaimed'] = 'Kan ikkje redigera kupongkohortar: {$a->claimed} kupongar er allereie gjort krav på.';
$string['err:coupon:editcohorts:ntypes'] = 'Kan ikkje redigera kupongkohortar: utvalet ditt inneheld òg kupongar av desse typane: {$a}.';
$string['err:coupon:editcourses:nclaimed'] = 'Kan ikkje redigera kupongkurs: {$a->claimed} kupongar er allereie gjort krav på.';
$string['err:coupon:editcourses:ntypes'] = 'Kan ikkje redigera kupongkurs. Utvalet ditt inneheld òg kupongar av desse typane: {$a}.';
$string['err:coupon:generic'] = 'Noko gjekk galt. Kontakt systemadministrator.';
$string['err:download-not-exists'] = 'Arkivet du vil lasta ned finst ikkje lenger<br/>
Du har truleg allereie lasta ned arkivet.<br/>
Viss du er heilt sikker på at du har <i>ikkje</i> lasta ned dei genererte kupongane sjølv. Ta kontakt med systemadministrator.';
$string['err:editcoupon:notcohortcoupon'] = 'Underforstått kupong er ikkje ein kupong av kohorttypen: kan ikkje halda fram';
$string['err:editcoupon:notcoursecoupon'] = 'Underforstått kupong er ikkje ein kupong av emnetypen: kan ikkje halda fram';
$string['err:expiration:date'] = 'Utløpsdatoen er ugyldig (må vera etter {$a})';
$string['err:flags:nonumericonly'] = 'Nummer berre kupongkoder er ikkje tillate';
$string['err:idnumber-not-unique'] = 'ID-nummer må vera unikt';
$string['err:myrequests:finalized'] = 'Denne kupongførespurnaden er allereie ferdig.';
$string['err:not-a-requestuser'] = 'Du har utilstrekkeleg tilgang til denne sida';
$string['err:overflow'] = 'Meir enn {$a} treff funne for søket ditt: vennligst avgrens søket';
$string['err:revert:params'] = 'Ikkje nok parametrar oppgjevne (forvent: procid eller modid)';
$string['err:revertcohortmod:sourcecohortnotexists'] = 'Kan ikkje gå tilbake: opphavleg kohort finst ikkje lenger';
$string['err:revertcohortmod:targetcohortnotexists'] = 'Kan ikkje gå tilbake: målkohorten finst ikkje lenger';
$string['err:revertcoursemod:sourcecoursenotexists'] = 'Kan ikkje gå tilbake: Det opphavlege emnet finst ikkje lenger';
$string['err:revertcoursemod:targetcoursenotexists'] = 'Kan ikkje gå tilbake: målkurset finst ikkje lenger';
$string['err:tab:enablemycouponsforru'] = '«mine kupongar» er ikkje slått på for vising.';
$string['err:tab:enablemyprogressforru'] = 'Slå på «min framdrift»';
$string['err:template:delete'] = 'Malen kunne ikkje slettast';
$string['err:template:duplicate'] = 'Malen kunne ikkje kopierast';
$string['error:already-enrolled-in-cohorts'] = 'Du er allereie registrert i alle kohortar';
$string['error:already-enrolled-in-courses'] = 'Du er allereie registrert på alle emnene';
$string['error:alternative_email_invalid'] = 'Dersom du har kryssa av for «bruk alternativ e-post» skal dette feltet innehalda ei gyldig e-postadresse.';
$string['error:alternative_email_required'] = 'Dersom du har kryssa av for «bruk alternativ e-post» krevst dette feltet.';
$string['error:cohort-not-found'] = 'Fann ikkje kohorten';
$string['error:cohort_sync'] = 'Ein feil oppstod under synkronisering av kohortane. Kontakt kundestøtte.';
$string['error:coupon:generator'] = 'Feil oppstod i generatoren:<br/>{$a}';
$string['error:coupon_already_used'] = 'Kupongen med denne koden er allereie i bruk.';
$string['error:coupon_already_used_other'] = 'Kupongen med denne koden er allereie brukt av nokon andre.';
$string['error:coupon_already_used_self'] = 'Kupongen med denne koden er allereie brukt av deg.';
$string['error:coupon_amount-recipients-both-set'] = 'Oppgje talet på kupongar å laga ELLER ei csv-liste over mottakarar.';
$string['error:coupon_amount-recipients-both-unset'] = 'Anten dette feltet eller feltet Mottakar må vera sett.';
$string['error:coupon_amount_too_high'] = 'Oppgje ein amonut mellom {$a->min} og {$a->max}.';
$string['error:coupon_reserved'] = 'Kupongen med denne koden er reservert for ein annan brukar.';
$string['error:course-coupons-not-copied'] = 'Ein feil oppstod under freistnad på å kopiera kupongkurs til den nye tabellen coupon_courses. Ta kontakt med kundestøtte.';
$string['error:course-not-found'] = 'Fann ikkje emnet.';
$string['error:group-not-found'] = 'Fann ikkje gruppa';
$string['error:grouping-not-found'] = 'Fann ikkje gruppering';
$string['error:invalid_coupon_code'] = 'Du har skrive inn ein ugyldig kupongkode.';
$string['error:invalid_email'] = 'Oppgje ei gyldig e-post-adresse.';
$string['error:missing_cohort'] = 'Kohorten(e) som er kopla til denne kupongen finst ikkje lenger. Ta kontakt med kundestøtte.';
$string['error:missing_course'] = 'Kurset som er kopla til denne kupongen finst ikkje lenger. Ta kontakt med kundestøtte.';
$string['error:missing_group'] = 'Gruppa som er kopla til denne kupongen finst ikkje lenger. Ta kontakt med kundestøtte.';
$string['error:moodledata_not_writable'] = 'Mappa moodledata/coupon_logos er ikkje skrivbar. Rett opp løyva dine.';
$string['error:myrequests:user'] = 'Du har ikkje lov til å utføra denne førespurnaden på vegner til ein annan person';
$string['error:no-more-course-choices'] = 'Du har ikkje fleire banar å velja mellom.<br/>
Det ser ut til at du allereie er registrert på alle kursene denne kupongen er gyldig for.<br/>
<br/>Dersom du meiner dette er feil, kontakt systemadministrator.';
$string['error:no_coupons_submitted'] = 'Ingen av kupongane dine har vorte brukt enno.';
$string['error:nopermission'] = 'Du har ikkje løyve til å gjera dette';
$string['error:numeric_only'] = 'Dette feltet må vera numerisk.';
$string['error:plugin_disabled'] = 'Cohort_sync-tillegget er slått av. Ta kontakt med kundestøtte.';
$string['error:recipients-columns-missing'] = 'Klarte ikkje å validera fila. Er du sikker på at du skreiv inn dei høgre kolonnene og skiljeteikna?<br/>
Følgjande kolonner <i>må</i> verta til stades i den første raden med namnet nøyaktig slik det er oppgjeve: {$a}';
$string['error:recipients-email-invalid'] = 'E- postadressa {$a->email} er ugyldig. Rett henne i csv- fila.';
$string['error:recipients-empty'] = 'Oppgje minst ein brukar.';
$string['error:recipients-extension'] = 'Du kan berre laste opp .csv-filer.';
$string['error:recipients-invalid'] = 'Klarte ikkje å validera fila. Er du sikker på at du skreiv inn dei høgre kolonnene og skiljeteikna?';
$string['error:recipients-max-exceeded'] = 'Din csv-fil har overskredet maksimumet på 10 000 kupongbrukarar. Avgrens den.';
$string['error:required'] = 'Dette feltet er påkrevd.';
$string['error:sessions-expired'] = 'Økta di har gått ut på dato. Prøv igjen.';
$string['error:unable_to_enrol'] = 'Ein feil oppstod under freistnad på å melde deg på det nye emnet. Ta kontakt med kundestøtte.';
$string['error:validate-courses'] = 'Feil ved validering av emner:
{$a}';
$string['error:validate-groupings'] = 'Grupperar valideringsfeil:<br/>{$a}';
$string['error:wrong_code_length'] = 'Skriv inn eit tal mellom 6 og 32.';
$string['error:wrong_doc_page'] = 'Du prøver å opna ei side som ikkje finst.';
$string['error:wrong_image_size'] = 'Den opplasta bakgrunnen har ikkje den nødvendige storleiken. Last opp eit bilete med eit forhold på 210 x 297 mm.';
$string['event:coupon:cohortreplaced'] = 'Kupongkohort erstatta';
$string['event:coupon:coursereplaced'] = 'Kupongkurs erstatta';
$string['event:coupon:used'] = 'Kupongen vart løyst inn';
$string['eventelementcreated'] = 'Laga malelement';
$string['eventelementdeleted'] = 'Malelement sletta';
$string['eventelementupdated'] = 'Malelement oppdatert';
$string['eventpagecreated'] = 'Laga malside';
$string['eventpagedeleted'] = 'Malside sletta';
$string['eventpageupdated'] = 'Malside oppdatert';
$string['eventtemplatecreated'] = 'Laga mal';
$string['eventtemplatedeleted'] = 'Mal sletta';
$string['eventtemplateupdated'] = 'Mal oppdatert';
$string['exampledatawarning'] = 'Nokre av desse verdiane kan berre vere eit eksempel på at plasseringa av grunnstoffa er mogleg.';
$string['excluding'] = 'ekskluderer {$a}';
$string['expiration:date'] = 'Dato';
$string['expiration:duration'] = 'Lengd';
$string['expiration:none'] = 'Ingen';
$string['expirydate'] = 'Utløpsdato';
$string['extendaccess'] = '{$a} ekstra';
$string['extendenrol:abort-no-users'] = 'Feil: det vart ikkje funne nokon brukarar som kan utvida registreringar<br/>
Brukarar kan anten alle vera påmeldt på ubestemt tid, eller ingen brukarar er funne for dette kurset / desse kursene.';
$string['extendusers:recipient'] = 'Mottakarar';
$string['extendusers:recipient:me'] = 'Sjølv';
$string['extendusers:recipient:users'] = 'Indikerte brukarar';
$string['extendusers:recipient_help'] = 'Denne innstillinga indikerer kven som skal få kupongkodane eller filene';
$string['findbatches:noselectionstring'] = 'Ingen parti er valde enno';
$string['findbatches:placeholder'] = '... vel parti ...';
$string['findcohortcourses:noselectionstring'] = 'ingen utval enno';
$string['findcohorts:noselectionstring'] = 'ingen kohort( er) valde enno';
$string['findcohorts:placeholder'] = '... vel kohort ...';
$string['findcourses'] = 'Tillatte banar';
$string['findcourses:noselectionstring'] = 'ingen emne enno';
$string['findcourses:placeholder'] = '... vel emne ...';
$string['findcourses_help'] = 'Kursa som er valde / lagt til her vil vera dei einaste som brukaren vil få lov til å laga kupongar for<br/>
Ikkje merk deg <i>har</i> for å lage eit utval. Det er ikkje mogleg å la dette feltet vera tomt, slik at alle emne kan veljast';
$string['findusers:noselectionstring'] = 'ingen brukar vald enno';
$string['findusers:placeholder'] = '... vel brukar ...';
$string['font'] = 'Skrifttype';
$string['font_help'] = 'Skrifta som vert brukt til å laga dette elementet.';
$string['fontcolour'] = 'Farge';
$string['fontcolour_help'] = 'Farge på skrifta.';
$string['fontsize'] = 'Storleik';
$string['fontsize_help'] = 'Storleiken på skrifta, i punkt.';
$string['forcelogo_exp'] = '<i>Dersom logoutvalet er slått av for denne brukaren, vil du <b>må</b> vel ein forvald logo i nedtrekksmenyen som skal gjelda for alle kupongane denne brukaren ber om</i>';
$string['forcerole_exp'] = '<i>Dersom rollevalet er slått av for denne brukaren, vil du <b>må</b> vel ei forvald rolle i nedtrekksmenyen som skal gjelda for alle kupongar denne brukaren ber om</i>';
$string['generator:export:mail:body'] = 'Kjære {$a->fullname},<br /><br />
Du mottar denne meldinga fordi det har vore nyleg genererte kupongar.<br/>
Kupongane kan lastast ned frå {$a->downloadlink} (krev innlogging i Moodle).<br />
Legg merke til at denne lenkja berre kan brukast ein gong. Etter at du har lasta ned dei genererte kupongane, kan ikkje lenkja lenger brukast.<br />
Med venleg helsing,<br /><br />
{$a->signoff}';
$string['generator:export:mail:subject'] = 'Kupongar klare til nedlasting';
$string['generator:extendenrolment:invalidcourse'] = 'Ugyldig kurs';
$string['generator:uselogo'] = 'Lag PDF med ein logo (og statiske tekstar)';
$string['generator:usetemplate'] = 'Lag PDF frå ein mal';
$string['generatorsettings'] = 'Innstillingar for kodegenerator';
$string['generatortype'] = 'Kjeldemetoden';
$string['heading:administration'] = 'Handter';
$string['heading:amountForm'] = 'Innstillingar for tal';
$string['heading:cohortandvars'] = 'Vel kupongvariablar, kohort(-ar) og innskrivingsvariablar for emne';
$string['heading:cohortlinkcourses'] = 'Lenkekurs til kohort(ar)';
$string['heading:coupon_type'] = 'Type kupong';
$string['heading:courseandvars'] = 'Vel kupongvariablar, emne og emneregistreringsvariablar';
$string['heading:coursegroupingandvars'] = 'Vel kupongvariablar, emnegruppering og innskrivingsvariablar';
$string['heading:coursegroups'] = 'Kopla emnegrupper til valde emne';
$string['heading:csvForm'] = 'CSV-innstillingar';
$string['heading:expiration_settings'] = 'Utløpsinnstillingar';
$string['heading:extendenrolment'] = 'Forlenging av påmelding';
$string['heading:general_settings'] = 'Siste innstillingar';
$string['heading:generatecoupons'] = 'Lag kupongar';
$string['heading:generatormethod'] = 'Vel korleis du vil laga kupongane';
$string['heading:imageupload'] = 'Last opp bilete';
$string['heading:info'] = 'Info';
$string['heading:input_cohorts'] = 'Vel kohort';
$string['heading:input_coupon'] = 'Skriv inn kupongkode';
$string['heading:input_course'] = 'Vel bane(r)';
$string['heading:input_groups'] = 'Vel grupper';
$string['heading:inputcoupons'] = 'Skriv inn kupongkode';
$string['heading:label_instructions'] = 'Instruksjonar';
$string['heading:mailsettings'] = 'E-postinnstillingar';
$string['heading:manualForm'] = 'Manuelle innstillingar';
$string['height'] = 'Høgd';
$string['height_help'] = 'Høgda på PDF-sida i mm. Eit A4-ark er 297 mm høgt, medan Letter-formatet er 279 mm høgt.';
$string['here'] = 'her';
$string['image'] = 'Bilete';
$string['import:voucher:confirm'] = 'Importer data frå blokk_voucher';
$string['import:voucher:desc'] = 'Importer alle tilgjengelege og gjeldande kupongdata frå block_voucher.<br/>
Vi vil (prøva å) importera alle kupongar, lenkja kurs-/kohortdata, e-postmalar og PDF-malar, sjølv om
me kan <i>ikkje</i> garanterer full import utan feil.<br/>
Det er likevel mest sannsynleg at import av dei grunnleggjande kupongkodene og lenkja data vil lykkes utan problem.';
$string['indefinite'] = 'Ubestemt';
$string['intfsettings'] = 'Innstillingar for grensesnitt';
$string['invalidcode'] = 'Ugyldig kode oppgitt.';
$string['invalidcolour'] = 'Ugyldig farge vald. Skriv inn eit gyldig HTML-fargenamn, eller ein sekssifret heksadesimal farge.';
$string['invalidelementwidthorheightnotnumber'] = 'Oppgje eit gyldig tal.';
$string['invalidelementwidthorheightzeroallowed'] = 'Skriv inn eit tal større enn eller lik 0.';
$string['invalidelementwidthorheightzeronotallowed'] = 'Skriv inn eit tal større enn 0.';
$string['invalidheight'] = 'Høgda må vera eit gyldig tal større enn 0.';
$string['invalidmargin'] = 'Margen må vera eit gyldig tal større enn 0.';
$string['invalidposition'] = 'Vel eit positivt tal for posisjon {$a}.';
$string['invalidwidth'] = 'Breidda må vera eit gyldig tal større enn 0.';
$string['knowncourses'] = 'Kjende kurs';
$string['label:alternative_email'] = 'Alternativ e-post';
$string['label:alternative_email_help'] = 'Send kupongar til denne e-post-adressa som standard.';
$string['label:api_enabled'] = 'Bruk API';
$string['label:api_enabled_desc'] = 'Kupong-API-et gjer det mogleg å generere kupongar frå eit eksternt system.';
$string['label:api_password'] = 'API-passord';
$string['label:api_password_desc'] = 'Passordet som kan brukast til å laga ein kupong med API-en.';
$string['label:api_user'] = 'API-brukar';
$string['label:api_user_desc'] = 'Brukarnamnet som kan brukast til å laga ein kupong med API-en.';
$string['label:batchid'] = 'Partinamn';
$string['label:batchid_help'] = 'Gje partiet eit namn, slik at du kan kjenne det att seinare.<br/>
Partinamnet gjer det lettare å finne att dei genererte kupongane.<br/>
Om du ikkje oppgjev eit namn, blir det generert automatisk.';
$string['label:buttonclass'] = 'Klasse for knapp/lenkje';
$string['label:buttonclass_desc'] = 'Vel knappeklasse. Dette påverkar korleis lenkjer vert viste';
$string['label:ccactivatesuspended'] = 'Slå på påmeldingane på nytt (berre kupongar)?';
$string['label:ccactivatesuspended_help'] = 'Dersom ein brukar prøver å løyse inn ein kupongkode og allereie har ei <i>suspendert</i> påmelding til kurset, justerer og aktiverer denne innstillinga påmeldinga på nytt. Startdatoen og lengda blir òg justerte ved behov. Dersom innstillinga er av, blir ikkje suspenderte påmeldingar endra.';
$string['label:ccupdateactiveenrolments'] = 'Oppdatering av påmeldingar?';
$string['label:ccupdateactiveenrolments_help'] = 'Gjer at eksisterande registreringar vil verta oppdaterte (det vil seia at detaljane for registreringa, slik som start- og sluttdato, vil verta oppdaterte viss det er aktuelt)';
$string['label:claimworkflow'] = 'Kupong som hevdar arbeidsflyt';
$string['label:claimworkflow_help'] = 'Denne innstillinga endrar korleis kupongar vert gjort krav på. Foreløpig fungerer dette berre for kupongar av emnetypen. Definerte arbeidsflytar:<br/>{$a}';
$string['label:cleanupage'] = 'Største alder?';
$string['label:cleanupage_help'] = 'Skriv inn maksimumsalderen for ein ubrukt kupong før han vert fjerna';
$string['label:cohort'] = 'Kohort';
$string['label:connected_courses'] = 'Tilkopla bane(r)';
$string['label:coupon_amount'] = 'Mengde kupongar';
$string['label:coupon_amount_help'] = 'Dette er mengda kupongar som vert genererte. Bruk dette feltet ELLER feltmottakarane, ikkje begge.';
$string['label:coupon_code'] = 'Kupongkode';
$string['label:coupon_code_flags'] = 'Kodegeneratorflagg';
$string['label:coupon_code_flags_help'] = 'Vel forvald teiknsett å bruka når kupongkodar vert laga';
$string['label:coupon_code_help'] = 'Kupongkoden er den unike koden som er kopla til kvar enkelt kupong. Du finn denne koden på kupongen din.';
$string['label:coupon_code_length'] = 'Kodelengd';
$string['label:coupon_code_length_help'] = 'Mengde teikn i kupongkoden.';
$string['label:coupon_cohorts'] = 'Kohort(ar)';
$string['label:coupon_cohorts_help'] = 'Vel éin eller fleire kohortar brukarane dine vert registrerte i.';
$string['label:coupon_connect_course'] = 'Legg til bane(r)';
$string['label:coupon_connect_course_help'] = 'Vel alle kursa du ønskjer å leggja til i kohorten.
 <br /><b><i>Merknad: </i></b>Alle brukarar som allereie er innskrivne i denne kohorten vil òg bli innskrivne i dei valde kursene!';
$string['label:coupon_courses'] = 'Bane(r)';
$string['label:coupon_courses_help'] = 'Vel emnene brukarane dine vert registrerte på.';
$string['label:coupon_email'] = 'E-postadresse';
$string['label:coupon_email_help'] = 'Dette er e-postadressa kupongane vert send til.';
$string['label:coupon_groups'] = 'Legg til gruppe(r)';
$string['label:coupon_groups_help'] = 'Vel gruppene du ønskjer at brukarane dine skal delta i når dei kjem inn på emnene.';
$string['label:coupon_recipients'] = 'Mottakarar';
$string['label:coupon_recipients_help'] = 'Med dette feltet kan du lasta opp ei CSV-fil med brukarar.';
$string['label:coupon_recipients_txt'] = 'Mottakarar';
$string['label:coupon_recipients_txt_help'] = 'I dette feltet kan du gjera dei siste endringane i den opplasta csv-fila.';
$string['label:coupon_role'] = 'Rolle';
$string['label:coupon_role_help'] = 'Vel kva rolle kupongane skal setjast opp med, eller la vera tom for standardval (vanlegvis student).';
$string['label:coupon_type'] = 'Lag kupong(ar) for';
$string['label:coupon_type_help'] = 'Kupongane vert genererte ut frå anten kurs eller ein eller fleire kohortar.';
$string['label:coursedisplay'] = 'Namn på banevising';
$string['label:coursedisplay_help'] = 'Kursnamn vert vist i ymse (kupong) oversyn ved å bruka den oppsette namnekonvensjonen';
$string['label:coursefullname'] = 'Fullt namn på bane(r)';
$string['label:coursenameappendidnumber'] = 'Ta med id-nummer i namn på emnevisinga?';
$string['label:coursenameappendidnumber_help'] = 'Viss det er valt, vil id-nummeret til emnet, dersom det er til stades, verta lagt til namnet på emnet.';
$string['label:courseshortname'] = 'Kort(e) banenamn';
$string['label:current_image'] = 'Noverande kupongbakgrunn';
$string['label:date_send_coupons'] = 'Send dato';
$string['label:date_send_coupons_help'] = 'Dato kupongane vil verta senda til mottakar(e).';
$string['label:defaultenrolmentperiod'] = 'Forvald registreringsperiode';
$string['label:defaultenrolmentperiod_help'] = 'Set til 0 for uavgrensa registrering';
$string['label:defaultgeneratecodesonly'] = 'Standard for berre «generate codes»';
$string['label:defaultgeneratecodesonly_help'] = 'Dette vil fungera som standardinnstilling for generatoren for berre «generate codes»';
$string['label:defaultlogo'] = 'Standard logo';
$string['label:defaultlogo_help'] = 'Vel logoen som skal brukast på alle kupongane til denne brukaren';
$string['label:defaultrole'] = 'Forvald rolle';
$string['label:defaultrole_help'] = 'Dette vil vera standardrolla som brukarar vert tildelt når dei hevdar ein kupong';
$string['label:displayinputhelp'] = 'Vis hjelpetekst for kuponginndata';
$string['label:displayinputhelp_help'] = 'Slå på dette for å visa ein tekst for sluttbrukarar over kupongfeltet.';
$string['label:displayregisterhelp'] = 'Vis hjelpetekst for registrering';
$string['label:displayregisterhelp_help'] = 'Slå på dette alternativet for å visa ein hjelpetekst for den ikkje-registrerte sluttbrukaren.<br/>
Dette vil visa ei kort forklaring over lenkja i blokka brukarar kan klikka for å registrera ein ny konto med ein kupongkode.';
$string['label:email_body'] = 'E-postmelding';
$string['label:email_body_help'] = 'E-postmeldinga som vert send til mottakarane av kupongane.';
$string['label:enablecleanup'] = 'Slå på opprydding av ubrukte kupongar?';
$string['label:enablecleanup_help'] = 'Kryss av her for å fjerna ubrukte kupongar automatisk';
$string['label:enableeditcohorts'] = 'Slå på endring av kohortkupongar?';
$string['label:enableeditcohorts_help'] = 'Gjer at kohortkupongar som har vore ubrukte kan redigerast. Dette tyder at kohortreferansane til desse kan endrast.<br/><strong>Dette er avansert åtferd og kan føre til uventa sideeffektar, avhengig av korleis kupongar vert brukt.</strong>';
$string['label:enableeditcourses'] = 'Slå på endring av emnekupongar?';
$string['label:enableeditcourses_help'] = 'Gjer at emnekupongar som ikkje er brukt kan redigerast. Dette tyder at emnereferansane til desse kan endrast.<br/><strong>Dette er avansert åtferd og kan føre til uventa sideeffektar, avhengig av korleis kupongar vert brukt.</strong>';
$string['label:enablemycouponsforru'] = 'Bruk «mine kupongar»';
$string['label:enablemycouponsforru_help'] = 'Denne innstillinga slår på/av ein tabell for førespurnadsbrukarar der dei kan sjå kupongane
med statusen deira (brukt/ubrukt) og anna info';
$string['label:enablemyprogressforru'] = 'Slå på «min framdrift»';
$string['label:enablemyprogressforru_help'] = 'Denne innstillinga slår på/av ein framdriftsrapport for førespurnadsbrukarar om kupongkoder
som er eigd av dei.';
$string['label:enrolment_period'] = 'Påmeldingsperiode';
$string['label:enrolment_period_help'] = 'Periode (i dagar) vil brukaren verta registrert i emnene. Viss seten til 0 vil ingen slutt verta utførd.';
$string['label:enrolment_perioddefault'] = 'Standard påmeldingsperiode';
$string['label:enter_coupon_code'] = 'Skriv inn kupongkoden din her';
$string['label:extendperiod'] = 'Utvidingsperiode for påmelding';
$string['label:extendperiod:desc'] = 'Set opp valfri utvidingsperiode under. Dersom <i>ikkje</i> slått på eller sett til 0, registrering vil verta til ubestemt registrering';
$string['label:extendusers:desc'] = 'Vel ein eller fleire brukarar under.<br/>
Du ser berre brukarar som har <i>manuell</i> innskriving og ha sluttdato sett til innskrivingane sine.';
$string['label:font'] = 'Skrift som skal brukast i PDF';
$string['label:font_help'] = 'Vel skrifta som skal brukast når PDF-en vert generert. I dei fleste tilfelle er standardinnstillingane tilstrekkelege.<br/>
Dersom du treng spesiell språkstøtte (kyrillisk, arabisk, farsi, osv.), kan det vera lurt å velja ein annan skrift.
';
$string['label:forceenableemailregistration'] = 'Tving til sjølvregistrering via e-post';
$string['label:forceenableemailregistration_help'] = 'Viss det er kryssa av her, vil dette gjera det mogleg å registrera seg via e-postautentisering, sjølv om dette er slått av som sjølvregistreringsmetode.';
$string['label:courses_to_show_in_findcourses_dropdown'] = 'Kurs som skal visast i nedtrekkslista';
$string['label:courses_to_show_in_findcourses_dropdown_help'] = 'Skriv inn ID-ane til kursa du vil vise i nedtrekkslista. Skil fleire ID-ar med komma.<br><br>
<b>Døme:</b> 123,2,1,5,45';
$string['label:forcelogo'] = 'Tvungen logo';
$string['label:forcelogo_help'] = 'Vel logoen som skal brukast på alle kupongane til denne brukaren';
$string['label:forcerole'] = 'Tvungen rolle';
$string['label:forcerole_help'] = 'Vel rolla som vert tvinga på alle kupongane til denne brukaren';
$string['label:generate_pdfs'] = 'Lag separate PDF-ar';
$string['label:generate_pdfs_help'] = 'Du kan velja her om du vil motta kupongane dine i anten ei enkelt fil eller kvar kupong i ein eigen PDF-fil.';
$string['label:generatecodesonly'] = 'Berre laga kodar';
$string['label:generatecodesonly_help'] = 'Dersom du aktiverer dette valet, vert berre kodar genererte.<br/>
Dette betyr at det fullstendige e-postvalet og oppretting av PDF-filer vil verta hoppa over!';
$string['label:groupingselectactiveonly'] = 'Berre aktive påmeldingar?';
$string['label:groupingselectactiveonly_help'] = 'Dersom det ikkje er kryssa av, vil alle emne verta sjekka for påmeldingar, inkludert aktive.<br/>
Dette tyder at sjølv inaktive/utgåtte påmeldingar vil telle mot kursene brukaren som løser inn kupongen er registrert i.<br/>
Alle kurs den innløsende personen kan velja vil bli kompensert for kurs han eller ho er alreay registrert i';
$string['label:hidetabs'] = 'Arkfaner å gøyma';
$string['label:hidetabs_help'] = 'Vel fanene du ikkje brukar og vil gøyma for grensesnittet.';
$string['label:image'] = 'Bakgrunn for kupong';
$string['label:image_desc'] = 'Bakgrunn som skal plasserast i genererte kupongar';
$string['label:info_coupon_cohort_courses'] = 'Informasjon om side: kohortkurs';
$string['label:info_coupon_cohorts'] = 'Informasjon på sida: Vel kohortar';
$string['label:info_coupon_confirm'] = 'Informasjon på sida: Stadfest kupong';
$string['label:info_coupon_course'] = 'Informasjon på sida: Vel kurs';
$string['label:info_coupon_course_groups'] = 'Informasjon på sida: Vel kursgrupper';
$string['label:info_coupon_type'] = 'Informasjon på sida: Vel kupongtype';
$string['label:info_desc'] = 'Informasjonen vist over skjemaet.';
$string['label:info_imageupload'] = 'Informasjon på sida: Last opp bilete';
$string['label:logo'] = 'Kuponglogo/bakgrunn';
$string['label:mailusers'] = 'Send kupongar via e-post til valde kursdeltakarar.';
$string['label:max_coupons'] = 'Største tal på kupongar';
$string['label:max_coupons_desc'] = 'Kor mykje kupongar som kan lagast på ein gong.';
$string['label:no_courses_connected'] = 'Det er ingen kurs knytt til denne kohorten.';
$string['label:no_groups_selected'] = 'Det er ingen grupper knytt til desse kursene enno.';
$string['label:personalsendpdf'] = 'Send PDF med persontilpassa kupongar?';
$string['label:personalsendpdf_help'] = 'Viss det er kryssa av her, vil dette ta med PDF-en når du sender kupongar til personlege mottakarar.<br/>
Legg merke til at når dette er slått av, vil e-posta til mottakarar av personlege kupongar <i>skal</i> ha eit kupongkodefelt/malvariabel.<br/>
Dersom denne malvariabelen manglar og det ikkje vert sendt nokon PDF, vil ikkje mottakaren vita kva for kupongkode som skal skrivast inn.
';
$string['label:redirect_url'] = 'Omdirigeringsadresse';
$string['label:redirect_url_help'] = 'Destinasjonsbrukarane vil verta sendt til etter at dei har skrive inn kupongkoden sin.';
$string['label:renderqrcode'] = 'Bruk QR-kode?';
$string['label:renderqrcode_help'] = 'Slå av eller på dette valet for å ta med QR-kodar i den genererte PDF-en.';
$string['label:selected_cohort'] = 'Vald kohort';
$string['label:selected_courses'] = 'Valde emne';
$string['label:selected_groups'] = 'Valde gruppe(r)';
$string['label:seperatepersonalcoupontab'] = 'Vil du leggja til ei tilpassa kupongfane?';
$string['label:seperatepersonalcoupontab_help'] = 'Viss det er kryssa av her, vil dette innehalda ei ekstra fane som er spesifikk for persontilpassa kupongar.<br/>
Standard brukte/ubrukte kupongfaner vil sjølvsagt vera tilgjengelege uansett kva og persontilpassa kupongar <i>vil</i> alltid vera tilgjengeleg på desse fanene.<br/>
Denne innstillinga påverkar derfor ikkje fanene for brukte/ubrukte kupongar.
';
$string['label:showform'] = 'Val for generator';
$string['label:type_cohorts'] = 'Innmelding i kohort(ar)';
$string['label:type_course'] = 'Kursregistrering';
$string['label:type_coursegrouping'] = 'Kursgruppering (velj X av Y-kursa som skal skrivast inn)';
$string['label:use_alternative_email'] = 'Send til alternativ e-post';
$string['label:use_alternative_email_help'] = 'Når denne er kryssa av, vil han som standard bruka e- postadressa oppgjeven i feltet Alternativ e- post.';
$string['label:useloginlayoutonsignup'] = 'Bruk «logg inn»-sideutforming ved intern registrering?';
$string['label:useloginlayoutonsignup_help'] = 'Viss det er kryssa av her, vil standard «logg inn»-sideutforming brukast på den interne registreringssida.<br/>
Dette betyr at registreringssida er strippt for alle topptekstar og botntekstar, og berre gjev sjølve registreringsforma.';
$string['label:users'] = 'Brukar(e)';
$string['label:wf2abortifanyenrolled'] = 'Arbeidsflyt 2: Avbryt prosessering om ikkje alle er registrerte?';
$string['label:wf2abortifanyenrolled_help'] = 'Når arbeidsflyt 2 vert brukt, vil denne innstillinga visa om me avbryt prosessen (derfor ikkje kreve kupongen)
når brukaren er <i>ikkje</i> registrert i alle kurs (kontrollert) eller om vi opprettar/oppdaterer alle påmeldingar.';
$string['landscape'] = 'Liggjande';
$string['languageoptions'] = 'Tving språk';
$string['leftmargin'] = 'Venstremarg';
$string['leftmargin_help'] = 'Dette er venstremargen til PDF-en i mm.';
$string['letters'] = 'Små bokstavar';
$string['load'] = 'Last';
$string['load_mailtemplate'] = 'E-postmal';
$string['load_mailtemplate_help'] = 'Vel ein e-postmal. Pass på: Dette vil oppfriska sida for å lasta innhaldet i e-postmalen';
$string['loadtemplate'] = 'Last ned mal';
$string['loadtemplatemsg'] = 'Er du sikker på at du vil lasta denne malen? Dette vil fjerna alle eksisterande sider og element for dette sertifikatet.';
$string['logo:default'] = 'Standard logo';
$string['logo:none'] = 'Ikkje bruk ein logo';
$string['logomanager:desc'] = 'Administrer logoar som kan brukast på kupongane i PDF-format.<br/>
Ver merksam på storleiken på bileta du lastar opp.<br/>
Du <i>bør</i> berre bruke A4-bilete med 300 dpi (2480 × 3508 pikslar).<br/>
<i>Alle</i> andre biletstorleikar kan gje uventa resultat.
';
$string['mailtemplates'] = 'Handter e-postmalar';
$string['mailtemplates:title'] = 'Handter e-postmalar';
$string['managetemplates'] = 'Handter malar';
$string['managetemplatesdesc'] = 'Denne lenkja vil ta deg til ei ny skjerm der du vil kunna handtera malar brukt av malaktivitetar i emne.';
$string['massaction'] = 'Vel massehandling';
$string['messageprovider:coupon_notification'] = 'Varsling om genererte kupongar';
$string['messageprovider:coupon_task_notification'] = 'Personlege kupongar sende ut varsling';
$string['missing_config_info'] = 'Legg til ekstra informasjon her - for å setjast opp i det globale oppsettet av blokka.';
$string['modify'] = 'Rediger';
$string['name'] = 'Namn';
$string['nametoolong'] = 'Du har gått over den største tillatne lengda for namnet';
$string['noimage'] = 'Inga bilete';
$string['notemplates'] = 'Ingen malar';
$string['notify:already_enrolled_in_course_list'] = 'Du er allereie innskriven i emne: {$a}';
$string['notify:already_enrolled_in_course_list_all_suspended'] = 'Du er allereie registrert i: {$a->suspendedcourses}. Alle desse registreringane er suspenderte.';
$string['notify:already_enrolled_in_course_list_with_suspended'] = 'Du er allereie aktivt registrert i: {$a->activecourses}. Du har inaktive registreringar i: {$a->suspendedcourses}';
$string['notify:already_enrolled_in_courses'] = 'Du er allereie påmeldt';
$string['notify:now_enrolled_in_courses'] = 'Du er no innskriven i emne: {$a}';
$string['numbersuffix_nd_as_in_second'] = 'nd';
$string['numbersuffix_rd_as_in_third'] = 'rd';
$string['numbersuffix_st_as_in_first'] = 'st';
$string['numcourses'] = 'Største tal på banar å velja';
$string['numeric'] = 'Tal';
$string['options'] = 'Val';
$string['othersettings'] = 'Andre innstillingar';
$string['page'] = 'Side {$a}';
$string['page:generate_coupon.php:title'] = 'Lag kupongar';
$string['page:generate_coupon_step_five.php:title'] = 'Lag kupongar';
$string['page:generate_coupon_step_four.php:title'] = 'Lag kupongar';
$string['page:generate_coupon_step_three.php:title'] = 'Lag kupongar';
$string['page:generate_coupon_step_two.php:title'] = 'Lag kupongar';
$string['page:unused_coupons.php:title'] = 'Ubrukte kupongar';
$string['pdf-meta:keywords'] = 'Moodle kupong';
$string['pdf-meta:subject'] = 'Moodle kupong';
$string['pdf-meta:title'] = 'Moodle kupong';
$string['pdf:titlename'] = 'Moodle kupong';
$string['pdf_generated'] = 'Kupongane er lagt ved denne e-posten i PDF-filer.<br /><br />';
$string['pdfmerge'] = 'PDF-utdata';
$string['pdfsettings'] = 'PDF-innstillingar';
$string['pluginname'] = 'Kupong';
$string['portrait'] = 'Ståande';
$string['posx'] = 'Posisjon X';
$string['posx_help'] = 'Dette er posisjonen i mm frå det øvre venstre hjørnet du ønskjer at elementet sitt referansepunkt skal lokalisere i x-retninga.';
$string['posy'] = 'Plassering Y';
$string['posy_help'] = 'Dette er posisjonen i mm frå det øvre venstre hjørnet du ønskjer at elementet sitt referansepunkt skal lokalisere i y-retninga.';
$string['preview-pdf'] = 'Førehandsvis PDF';
$string['print'] = 'Skriv ut';
$string['privacy:metadata:block_coupon'] = 'Kupongblokka lagrar kupong-/kupongkodar og lenkjer til brukarar som har gjort krav på han';
$string['privacy:metadata:block_coupon:claimed'] = 'Om kupongen vart løyst inn';
$string['privacy:metadata:block_coupon:email_body'] = 'Innhaldet i e-posten som ein (personleg) kupong vert sendt til, om det er i det heile tatt';
$string['privacy:metadata:block_coupon:for_user_email'] = 'E-postadresse til personen som ein (personleg) kupong vert sendt til, viss i det heile';
$string['privacy:metadata:block_coupon:for_user_gender'] = 'Kjønn på personen ein (personleg) kupong vert sendt til, viss i det heile';
$string['privacy:metadata:block_coupon:for_user_name'] = 'Namn på person som ein (personleg) kupong vert sendt til, viss i det heile';
$string['privacy:metadata:block_coupon:roleid'] = 'Rolle-ID som skal tileignast / på den tildelte kupongen';
$string['privacy:metadata:block_coupon:submission_code'] = 'Abonnementskode for kupong';
$string['privacy:metadata:block_coupon:timecreated'] = 'Tida posten vert oppretta';
$string['privacy:metadata:block_coupon:timeexpired'] = 'Kupongen går ut på dato';
$string['privacy:metadata:block_coupon:timemodified'] = 'Tida posten vert endra';
$string['privacy:metadata:block_coupon:userid'] = 'Den primære databasenøkkelen til Moodle-brukaren';
$string['privacy:metadata:block_coupon_requests:clientref'] = 'Klientreferanse';
$string['privacy:metadata:block_coupon_requests:configuration'] = 'Spesifikt oppsett';
$string['privacy:metadata:block_coupon_requests:denied'] = 'Om førespurnaden vart avslått eller ikkje';
$string['privacy:metadata:block_coupon_requests:finalized'] = 'Om førespurnaden vart fullførd eller ikkje';
$string['procid'] = 'Prosess-ID';
$string['promo'] = 'Kupongtillegg for Moodle';
$string['promodesc'] = 'Dette tillegget er skrive av Sebsoft Managed Hosting & Software Development
(<a href=\'http://www.sebsoft.nl/\' target=\'_new\'>http://sebsoft.nl</a>).<br /><br />
{$a}<br /><br />';
$string['rearrangeelements'] = 'Flytt elementa';
$string['rearrangeelementsheading'] = 'Dra og slepp element for å endra kor dei vert plasserte på sertifikatet.';
$string['recipient:gender'] = 'Kjønn';
$string['recipient:name'] = 'Mottakarnamn';
$string['recipient:none'] = 'Ingen';
$string['recipient:selected:users'] = 'Valde brukarar';
$string['recipients'] = 'Mottakarar';
$string['refpoint'] = 'Plassering av referansepunkt';
$string['refpoint_help'] = 'Referansepunktet er plasseringa av eit element der x- og y-koordinatane vert bestemt ut frå. Det vert vist med «+» som står midt i eller i hjørnene av elementet.';
$string['remove-count'] = 'Dette vil fjerna <i>{$a}</i> kupong(ar)';
$string['removecourse'] = 'Fjern bane «{$a}» frå vala';
$string['replacecohorts'] = 'Byt ut kohort(ar)';
$string['replacecohorts:err:nocoupons'] = 'Kupongar av uavhenta kohorttype finst ikkje';
$string['replacecourses'] = 'Byt ut bane(r)';
$string['replacecourses:err:nocoupons'] = 'Inga uavhenta kupongar av emnetypen finst';
$string['replacetemplate'] = 'Byt ut';
$string['report:cohorts'] = 'Kohort';
$string['report:coupon_code'] = 'Abonnementskode';
$string['report:dateformat'] = '%d-%m-%Y %H:%M:%S';
$string['report:dateformatymd'] = '%d-%m-%Y';
$string['report:download-excel'] = 'Last ned ubrukte kupongar';
$string['report:enrolperiod'] = 'Påmeldingsperiode';
$string['report:for_user_email'] = 'Planlagt for';
$string['report:for_user_name'] = 'Mottakarnamn';
$string['report:heading:action'] = 'Handling(ar)';
$string['report:heading:cohortname'] = 'Kohort(ar)';
$string['report:heading:coupon'] = 'Kupong';
$string['report:heading:couponcode'] = 'Brukt kode';
$string['report:heading:coursename'] = 'Banenamn';
$string['report:heading:coursetype'] = 'Banetype';
$string['report:heading:datecomplete'] = 'Dato fullført';
$string['report:heading:datestart'] = 'Startdato';
$string['report:heading:errormessage'] = 'Feil';
$string['report:heading:errortype'] = 'Type';
$string['report:heading:grade'] = 'Karakter';
$string['report:heading:iserror'] = 'Er det feil?';
$string['report:heading:status'] = 'Status';
$string['report:heading:timecreated'] = 'Dato';
$string['report:heading:type'] = 'Type';
$string['report:heading:user'] = 'Brukar';
$string['report:immediately'] = 'Umiddelbart';
$string['report:issend'] = 'Er sendt';
$string['report:owner'] = 'Eigar';
$string['report:senddate'] = 'Send dato';
$string['report:status_completed'] = 'Kurs fullført';
$string['report:status_not_started'] = 'Banen har ikkje starta enno';
$string['report:status_started'] = 'Banen starta';
$string['report:timeexpired'] = 'Utgår';
$string['request:accept:content'] = '<p>Kjære {$a->fullname}</p>,
<p>Du mottar denne meldinga fordi dei førespurde kupongane dine er genererte.<br/>
Kupongane er tilgjengelege for nedlasting i e-læringsmiljøet.<br /><br />
Klikk på {$a->downloadlink} for å få kupongane dine</p>{$a->custommessage}
<p>Med venleg helsing,<br /><br />
{$a->signoff}</p>';
$string['request:accept:custommessage'] = '<p>Følgjande merknad er lagt til: {$a}</p>';
$string['request:accept:heading'] = 'Godta denne kupongførespurnaden';
$string['request:accept:subject'] = 'Førespurnad om kupong godtek.';
$string['request:adduser:heading'] = 'Legg til ein brukar som kan laga kupongførespurnader';
$string['request:adduser:info'] = 'Vel ein brukar som vil få lov til å gjera kupongførespurnadar nedanfor.<br/>
Du kan byrja å skriva i veljaren under for å avgrensa brukarsøket.<br/>
Når du vel brukaren, klikk på neste, så vert du omdirigert til å setja opp innstillingane for denne brukaren.
';
$string['request:coupons'] = 'Be om kupongar';
$string['request:deny:heading'] = 'Nekt denne førespurnaden om kupong';
$string['request:deny:subject'] = 'Førespurnad om kupong nekta.';
$string['request:info'] = 'Førespurnad om {$a->amount} kupongar';
$string['request:message'] = 'Brukarmelding';
$string['request:sendmessage'] = 'Informer brukaren?';
$string['requestusersettings'] = 'Spør etter brukarinnstillingar';
$string['requestusersettings_desc'] = 'Denne delen har val for å avgrensa grensesnitt for kupongførespurnadar.<br/>
Desse innstillingane er spesielt innført for å avgrensa kva førespurnad brukarar kan sjå.<br/>
For GDPR-samsvar vil du kanskje slå av nokre av desse vala.';
$string['required:atleastonecohortorcourse'] = 'Vel minst eitt kurs eller éin kohort.';
$string['requiredtimenotmet'] = 'Du må bruke minst {$a->requiredtime} minutt i emnet før du får tilgang til dette sertifikatet.';
$string['revert:confirm'] = 'Eg forstår og ønskjer å tilbakestilla endringane.';
$string['revert:mod'] = 'Dette er ein enkel oppførings-reversjon for plate med ID {$a}.';
$string['revert:numfailed'] = '{$a} tilbakeføringar kunne ikkje gjerast (data reflekterer ikkje lenger korrekt/gjeldande tilstand eller kupong vart gjort krav på).';
$string['revert:numsuccess'] = '{$a} kupongar har vorte tilbakeførte.';
$string['revert:proc'] = 'Dette er ein batch-reversjon for poster med prosess-ID {$a}.';
$string['revertcohortmod'] = 'Tilbakestill endringar i kohorten.';
$string['revertcohortmod:descriptor'] = '<div class="alert alert-info">Du er i ferd med å forkasta kohortendringane gjort på {$a->numitems} kupongar.<br/>
{$a->extinfo}<br/>
Omgrepet vil seie at me vil angre handlinga der kohorten {$a->fromname} ({$a->fromidnumber}) vart oppdatert til {$a->toname} ({$a->toidnumber}).<br/><br/>
Merk at den/de relevante endringspostene vil fjernast som ein del av prosessen.
</div>';
$string['revertcoursemod'] = 'Angre kursendringane.';
$string['revertcoursemod:descriptor'] = '<div class="alert alert-info">Du er i ferd med å tilbakestilla kursendringane til {$a->numitems} kupongar.<br/>
{$a->extinfo}<br/>
Omgrepet vil seie at me vil angre handlinga der kurs {$a->fromname} ({$a->fromidnumber}) vart oppdatert til {$a->toname} ({$a->toidnumber}).<br/><br/>
Merk at den/de relevante endringspostene vil fjernast som ein del av prosessen.
</div>';
$string['revertmod'] = 'Forkast endring av element.';
$string['revertproc'] = 'Tilbakestill endring av prosess.';
$string['rightmargin'] = 'Høgremarg';
$string['rightmargin_help'] = 'Dette er høgremargen til PDF-en i mm.';
$string['save'] = 'Lagra';
$string['saveandclose'] = 'Lagra og lukk';
$string['saveandcontinue'] = 'Lagra og fortset';
$string['savechangespreview'] = 'Lagra endringar og førehandsvising';
$string['savetemplate'] = 'Lagra mal';
$string['searchcohorts:desc'] = 'Følgjande felt vil søkja i kohortane:<ul><li>Namn</li><li>ID-nummer</li><li>Skildring</li></ul>';
$string['searchcourses:desc'] = 'Kursa vert søkte etter desse felta:<ul><li>Kortnamn</li><li>Fullt namn</li><li>ID-nummer</li></ul>';
$string['select:logo'] = 'Vel mallogo';
$string['select:logo:desc'] = 'Vel ein mallogo.<br/>Dette vil berre verta brukt når ein PDF vil verta generert for kupongar.';
$string['select:logo_help'] = 'Vel ein mallogo.<br/>Dette vil berre verta brukt når ein PDF vil verta generert for kupongar.';
$string['separatepdfs'] = 'Lag separate PDF-ar';
$string['setprotection'] = 'Vel vern';
$string['setprotection_help'] = 'Vel handlingane du vil hindra brukarar i å gjera på dette sertifikatet.';
$string['showform-amount'] = 'Eg vil oppretta eit tilfeldig tal på kupongar';
$string['showform-csv'] = 'Eg vil laga kupongar med ein CSV med mottakarar';
$string['showform-manual'] = 'Eg vil setja opp mottakarane manuelt';
$string['showposxy'] = 'Vis posisjon X og Y';
$string['showposxy_desc'] = 'Dette vil vise X- og Y-posisjonen når eit element vert redigert, slik at brukaren kan spesifisera posisjonen nøyaktig.

Dette er ikkje nødvendig dersom du berre har tenkt å bruka dra-og-slepp-grensesnittet til dette formålet.';
$string['signup:login'] = 'Eg har allereie ein konto og vil logga inn';
$string['signup:success'] = 'Du har meldt deg på og vert no omdirigert til innloggingssida.<br/>
Kontroller at du faktisk har fått tilgang til emnet etter innlogging.';
$string['sourcecohort'] = 'Frå kohort';
$string['sourcecourse'] = 'Frå bane';
$string['sourceitem'] = 'Frå oppføring';
$string['str:coursegroupings:add'] = 'Legg til emnegruppering';
$string['str:inputhelp'] = 'Skriv inn kupongkoden du har fått, i feltet nedanfor for å få tilgang til kursa.';
$string['str:mandatory'] = 'Obligatorisk';
$string['str:optional'] = 'Valfritt';
$string['str:request:add'] = 'Be om kupongar';
$string['str:request:adduser'] = 'Legg til brukar';
$string['str:request:cohortcoupons'] = 'Be om kohortkupongar';
$string['str:request:coursecoupons'] = 'Be om kurskupongar';
$string['str:request:details'] = 'Mine førespurnadsdetaljer';
$string['str:signuphelp'] = 'Bruk lenkja nedanfor for å laga ein ny konto <i>med</i> ein kupongkode viss du mottok ein, men ikkje har nokon aktiv konto enno';
$string['success:coupon_used'] = 'Kupongen er løyst inn. Du har no tilgang til kursa.';
$string['success:template:delete'] = 'Mal sletta';
$string['success:template:duplicate'] = 'Mal duplisert';
$string['success:uploadimage'] = 'Det nye kupongbiletet er lasta opp.';
$string['systemimage'] = 'Biletet til nettstaden: {$a}';
$string['tab:apidocs'] = 'API-dokumentasjon';
$string['tab:cleaner'] = 'Rydd opp';
$string['tab:cpmycoupons'] = 'Mine kupongar';
$string['tab:downloadbatchlist'] = 'Batcharkiv';
$string['tab:errors'] = 'Feilmeldingar';
$string['tab:listrequests'] = 'Mine førespurnader';
$string['tab:maillog'] = 'E-postlogg';
$string['tab:personalcoupons'] = 'Tilpassa kupongar';
$string['tab:report'] = 'Framdriftsrapport';
$string['tab:requests'] = 'Kupongførespurnader';
$string['tab:requestusers'] = 'Brukarar som ber om kupongar';
$string['tab:unused'] = 'Ubrukte kupongar';
$string['tab:used'] = 'Brukte kupongar';
$string['tab:wzcoupongroupings'] = 'Handter emnegrupperingar';
$string['tab:wzcouponimage'] = 'Malbilete';
$string['tab:wzcoupons'] = 'Lag kupong(ar)';
$string['targetcohort'] = 'Til kohort';
$string['targetcourse'] = 'Til emne';
$string['targetitem'] = 'Til oppføring';
$string['task:cleanup'] = 'Rydd opp i ubrukte gamle kupongar';
$string['task:sendcoupons'] = 'Send planlagte kupongar';
$string['task:unenrolcohorts'] = 'Fjern utgåtte kuponginnmeldingar frå kohortar';
$string['tasksettings'] = 'Oppgåveinnstillingar';
$string['tasksettings_desc'] = '';
$string['template'] = 'Mal';
$string['templatename'] = 'Malnamn';
$string['templatenameexists'] = 'Det malnamnet er i bruk no. Vel eit anna.';
$string['templates'] = 'Malar';
$string['templatesettings'] = 'Malinnstillingar';
$string['text'] = 'Tekst';
$string['text_help'] = 'Dette er teksten som vert vist i PDF-en.';
$string['textsettings'] = 'Tekstinnstillingar';
$string['textsettings_desc'] = 'Her kan du setja opp eigendefinerte tekstar som skal visast av ulike veiviserskjermar for kuponggeneratoren';
$string['th:action'] = 'Handling(ar)';
$string['th:batchid'] = 'Parti';
$string['th:handedoutto'] = 'Utlevert til';
$string['edithandoutlastchanged'] = 'Rediger mottakar — Sist endra: {$a}';
$string['th:handedouttolastmodified'] = 'Mottakar sist endra';
$string['privacy:metadata:block_coupon:handedoutto'] = 'Mottakaren som eigaren av kupongen har oppgitt ved utleveringa.';
$string['th:claimedon'] = 'Løyst inn den';
$string['th:cohorts'] = 'Kohort';
$string['th:course'] = 'Kurs';
$string['th:enrolperiod'] = 'Påmeldingsperiode';
$string['th:for_user_email'] = 'Planlagt for';
$string['th:fullname'] = 'Fullt namn';
$string['th:groups'] = 'Gruppe(r)';
$string['th:immediately'] = 'Umiddelbart';
$string['th:issend'] = 'Sendt?';
$string['th:owner'] = 'Eigar';
$string['th:roleid'] = 'Rolle';
$string['th:senddate'] = 'Send dato';
$string['th:submission_code'] = 'Abonnementskode';
$string['th:tid'] = 'Tid-ID';
$string['th:timecreated'] = 'Oppretta den';
$string['th:usedby'] = 'Hevda av';
$string['timeafter'] = 'Oppretta etter';
$string['timebefore'] = 'Lagd før';
$string['topcenter'] = 'Midtstill';
$string['topleft'] = 'Øverst til venstre';
$string['topright'] = 'Øvre, høgre';
$string['type'] = 'Type';
$string['unlimited_access'] = 'uavgrenset';
$string['uploadimage'] = 'Last opp bilete';
$string['uploadimagedesc'] = 'Denne lenkja fører deg til ei ny skjerm der du kan lasta opp bilete. Bilete som vert lasta opp med
denne metoden vil vera tilgjengeleg på heile nettstaden din for alle brukarar som kan laga eit sertifikat.';
$string['url:api_docs'] = 'API-dokumentasjon';
$string['url:couponsignup'] = 'Registrer med ein kupongkode';
$string['url:generate_coupons'] = 'Generer kupong';
$string['url:input_coupon'] = 'Kupong for inndata';
$string['url:managelogos'] = 'Handter kupongbilete';
$string['url:uploadimage'] = 'Endre kupongbilete';
$string['url:view_reports'] = 'Vis rapportar';
$string['url:view_unused_coupons'] = 'Vis ubrukte kupongar';
$string['userconfig:allowselectenrolperiod'] = 'Tillat val av innmeldingsperiode';
$string['userconfig:allowselectlogo'] = 'Tillat utval av kuponglogo';
$string['userconfig:allowselectqr'] = 'Tillat utval av QR-kode inkludert';
$string['userconfig:allowselectrole'] = 'Tillat utval av rolle';
$string['userconfig:allowselectseperatepdf'] = 'Tillat utval av evne til å laga separate PDF-ar';
$string['userconfig:default'] = 'Standardinnstilling';
$string['userconfig:renderqrcode:default'] = 'Slå på inkludering av QR-kode som standard';
$string['userconfig:seperatepdf:default'] = 'Slå på å laga separate PDF-ar som standard';
$string['userdateformat'] = 'Datoformat for brukar';
$string['userlanguage'] = 'Bruk brukarinnstillingar';
$string['userlanguage_help'] = 'Du kan tvinga språket til malen til å overstyra språkinnstillingane til brukaren.';
$string['usetype'] = 'PDF-metode';
$string['view:api:heading'] = 'Kupong-API';
$string['view:api:title'] = 'Kupong-API';
$string['view:api_docs:heading'] = 'Dokumentasjon for kupong-API-et';
$string['view:api_docs:title'] = 'Dokumentasjon for kupong-API-et';
$string['view:cleanup:heading'] = 'Rens kupongar';
$string['view:cleanup:title'] = 'Rens kupongar';
$string['view:coursegroupings:admin:heading'] = 'Handter emnegrupperingar';
$string['view:coursegroupings:admin:title'] = 'Kursgrupperingar';
$string['view:download:heading'] = 'Last ned kupongane dine';
$string['view:download:title'] = 'Last ned kupongar';
$string['view:downloadbatches:title'] = 'Nedlastbare batcharkiv';
$string['view:errorreport:heading'] = 'Rapport - Kupongfeil';
$string['view:errorreport:title'] = 'Rapport - Kupongfeil';
$string['view:extendenrolment:heading'] = 'Kupong: innmeldingsutvidingar';
$string['view:extendenrolment:title'] = 'Kupong: innmeldingsutvidingar';
$string['view:extendenrolment_step1:heading'] = 'Utvid påmeldingar: vel emne';
$string['view:extendenrolment_step1:title'] = 'Utvid påmeldingar: vel emne';
$string['view:extendenrolment_step2:heading'] = 'Utvid påmeldingar: Vel brukarar';
$string['view:extendenrolment_step2:title'] = 'Utvid påmeldingar: Vel brukarar';
$string['view:extendenrolment_step3:heading'] = 'Utvid påmeldingar: stadfest';
$string['view:extendenrolment_step3:title'] = 'Utvid påmeldingar: stadfest';
$string['view:generate_coupon:heading'] = 'Generer kupong';
$string['view:generate_coupon:title'] = 'Generer kupong';
$string['view:generator:cohort:heading'] = 'Opprett kohortkupong(ar)';
$string['view:generator:cohort:title'] = 'Opprett kohortkupong(ar)';
$string['view:generator:course:heading'] = 'Lag banekupong(ar)';
$string['view:generator:course:title'] = 'Lag banekupong(ar)';
$string['view:generator:coursegroupings:heading'] = 'Lag kupongar for emnegruppering(ar)';
$string['view:generator:coursegroupings:title'] = 'coursegrouping kuponggenerator';
$string['view:index.php:title'] = 'Kuponggenerator';
$string['view:input_coupon:heading'] = 'Skriv inn kupongkode';
$string['view:input_coupon:title'] = 'Skriv inn kupongkode';
$string['view:mailtemplates'] = 'E-postmalar';
$string['view:reports-editlog:heading'] = 'Rediger logg';
$string['view:reports-editlog:title'] = 'Rediger logg';
$string['view:reports-maillog:heading'] = 'E-postlogg';
$string['view:reports-maillog:title'] = 'E-postlogg';
$string['view:reports-personal:heading'] = 'Rapport - Persontilpassa kupongar';
$string['view:reports-personal:title'] = 'Rapport - Persontilpassa kupongar';
$string['view:reports-unused:heading'] = 'Rapport - Ubrukte kupongar';
$string['view:reports-unused:title'] = 'Rapport - Ubrukte kupongar';
$string['view:reports-used:heading'] = 'Rapport - Brukte kupongar';
$string['view:reports-used:title'] = 'Rapport - Brukte kupongar';
$string['view:reports:heading'] = 'Rapport – kupongbasert framdrift';
$string['view:reports:title'] = 'Rapport – kupongbasert framdrift';
$string['view:request:heading'] = 'Be om kupongar';
$string['view:request:title'] = 'Be om kupongar';
$string['view:requests:admin:heading'] = 'Administrering av kupongførespurnad';
$string['view:requests:admin:title'] = 'Administrering av kupongførespurnad';
$string['view:selectcourses:heading'] = 'Vel emne(r) å melde seg på';
$string['view:selectcourses:title'] = 'Vel bane(r)';
$string['view:uploadimage:heading'] = 'Last opp ein ny kupongbakgrunn';
$string['view:uploadimage:title'] = 'Last opp kupongbakgrunn';
$string['view:userrequest:heading'] = 'Mine kupongførespurnader';
$string['view:userrequest:title'] = 'Mine kupongførespurnader';
$string['width'] = 'Breidde';
$string['width_help'] = 'Breidda på PDF-sida i mm. Eit A4-ark er 210 mm breitt, medan Letter-formatet er 216 mm breitt.';
$string['with-names'] = 'Med desse namna eller identifikatorane';
$string['withselectedcoupons'] = 'Med valde kupongar';
