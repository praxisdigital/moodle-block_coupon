<?php
// SPDX-License-Identifier: GPL-3.0-or-later

$string['action:coupon:delete'] = 'Ta bort kupong';
$string['action:coupon:delete:confirm'] = 'Är du säker på att du vill ta bort denna kupong? Detta kan inte ångras!';
$string['action:coursegrouping:delete'] = 'Ta bort gruppering';
$string['action:coursegrouping:details'] = 'Visa grupperingsdetaljer';
$string['action:coursegrouping:edit'] = 'Redigera gruppering';
$string['action:error:delete'] = 'Ta bort fel';
$string['addcohortstoexisting'] = 'Lägg till kohorter till kupongen? Om den inte är markerad, är gamla kohorter unlinked först.';
$string['addcoursestoexisting'] = 'Lägg till kurser i kupongen? Om den inte är markerad, kopplas gamla kurser inte först.';
$string['addelement'] = 'Lägg till element';
$string['addpage'] = 'Lägg till sida';
$string['affecteditems'] = 'Antal berörda';
$string['aligncenter'] = 'Centrerad';
$string['alignleft'] = 'Vänsterjustering';
$string['alignment'] = 'Justering';
$string['alignment_help'] = 'Egenskapen anger elementets horisontella justering. Vissa element kanske inte stöder detta, medan andras beteende kan skilja sig åt.';
$string['alignright'] = 'Högerjustering';
$string['alphachannel'] = 'Alfakanal';
$string['alphachannel_help'] = 'Det här värdet bestämmer hur genomskinlig bilden är. Du kan ställa in alfakanalen från 0 (helt genomskinlig) till 1 (helt ogenomskinlig).';
$string['and'] = 'och';
$string['batchidselect'] = 'Batch-ID';
$string['mybatchidselect'] = 'Mitt batch-ID';
$string['blockname'] = 'Kupong';
$string['button:continue'] = 'Fortsätt';
$string['button:next'] = 'Nästa';
$string['button:save'] = 'Skapa kuponger';
$string['button:submit_coupon_code'] = 'Lös in kupong';
$string['capitals'] = 'Stora bokstäver/huvudstäder';
$string['choose:courses:explain'] = 'Välj de kurser du vill anmäla dig till nedan.<br/>
Denna kupong låter dig välja {$a->maxamount} kurs(er).';
$string['claimee'] = 'Användaren som löste in kupongen';
$string['claimworkflow1_help'] = '1: original arbetsflöde: kuponger är alltid hävdade eller avvisas. I händelse av ett påstående, kupongkoden kommer att göras otillgänglig.';
$string['claimworkflow2_help'] = '2: utökat arbetsflöde: kuponger hävdas ibland. Om en användare försöker hävda en kurskupong med en eller flera kurser, och användaren redan är inskriven i alla länkade kurser,
Påståendet kommer inte att slutföras och kupongkoden kommer att förbli användbar.';
$string['claimworkflow:1'] = 'Standard (ursprungligt)';
$string['claimworkflow:2'] = 'Utökat (kupongkoder kan bli tillgängliga igen)';
$string['cleanup:confirm:confirmmessage'] = 'Ja, jag vill ta bort kuponger med dessa alternativ';
$string['cleanup:confirm:header'] = 'Bekräfta följande rengöringsalternativ';
$string['clientref'] = 'Kundreferens';
$string['request:batchname'] = 'Batchnamn';
$string['request:batchname:invalid'] = 'Batchnamn får inte innehålla snedstreck (/), omvända snedstreck (\\) eller styrtecken.';
$string['request:batchname:toolong'] = 'Batchnamnet får innehålla högst {$a} tecken.';
$string['request:batchname:plaintext'] = 'Ange batchnamnet som oformaterad text.';
$string['request:accept:batchname'] = 'Begäran godkändes. Slutligt batch-ID: {$a}';
$string['request:accept:deliveryfailed'] = 'Kupongerna i batch {$a} kunde inte skickas via e-post. Du kan försöka igen under Misslyckade leveranser.';
$string['request:delivery:busy'] = 'Begäran behandlas redan. Försök igen när sidan har uppdaterats.';
$string['request:delivery:failedlist'] = 'Misslyckade leveranser';
$string['request:delivery:notpending'] = 'Det finns ingen leverans att försöka skicka igen för den här begäran.';
$string['request:delivery:resend'] = 'Skicka kupongerna igen';
$string['request:delivery:resent'] = 'Kupongerna har skickats. Slutligt batch-ID: {$a}';
$string['request:delivery:unavailable'] = 'Kupongerna kan inte skickas igen eftersom den ursprungliga batchen eller mottagaren inte längre är tillgänglig.';
$string['privacy:metadata:block_coupon_requests:deliverydata'] = 'Ursprungliga kupong-ID:n och godkännandemeddelandet som sparas tills leveransen lyckas';
$string['privacy:metadata:block_coupon_requests:batchname'] = 'Batchnamnet som angavs av den som skickade begäran';
$string['privacy:metadata:block_coupon:batchid'] = 'Kupongens slutliga batch-ID';
$string['th:displaybatchname'] = 'Batchnamn';
$string['close'] = 'Stäng';
$string['cohort'] = 'kohort';
$string['cohortcouponsettings'] = 'Inställningar för kohortkuponger';
$string['cohortcouponsettings_help'] = 'Detta avsnitt är för inställningar specifikt relaterade till kohortkuponger';
$string['combinedpdf'] = 'Generera enstaka PDF';
$string['confirm:cohortinfo'] = 'Kohortinformation';
$string['confirm:coursegroupinginfo'] = 'Kursgruppering info';
$string['confirm:courseinfo'] = 'Kursinfo';
$string['confirm_coupons_sent_body'] = '
Hej,<br /><br />

Alla kuponger som du skapade den {$a->timecreated} har skickats.<br /><br />

Med vänlig hälsning<br /><br />

Moodle-administratören';
$string['confirm_coupons_sent_subject'] = 'Alla kuponger har skickats';
$string['copy'] = 'Kopiera';
$string['coupon:addinstance'] = 'Lägg till ett nytt kupongblock';
$string['coupon:administration'] = 'Administrera kupongblocket';
$string['coupon:claim:wronguser'] = 'Den här personliga kupongen är <i>inte</i> avsedd för dig.';
$string['coupon:cleanup:heading'] = 'Rengör kuponger';
$string['coupon:cleanup:info'] = 'Använd det här formuläret för att välja vilka kuponger som ska tas bort från systemet.<br/>
<b>Varning:</b> Den här åtgärden <i>tar bort</i> kuponger från systemet. När rensningen är klar går de inte att återställa.';
$string['coupon:coursegrouping:heading'] = 'Anpassa kursgruppering';
$string['coupon:deleted'] = 'Kupongen har tagits bort';
$string['coupon:expirationmethod'] = 'Utgångsmetod';
$string['coupon:expirationmethod_help'] = 'Utgångsmetoden anger hur man tillämpar utgång för de genererade kupongerna.<br/>
Följande alternativ är tillgängliga:<ul>
<li>Ingen: kupongerna förfaller inte</li>
<li>Datum: Ange utgångsdatum</li>
<li>Varaktighet: kuponger löper ut efter den angivna tiden (i förhållande till datumet för skapandet)</li>
</ul>
Observera att utgångna kuponger tas bort automatiskt när exprationsdatumet har passerat.
Ingen historik eller någon arkivering kommer att göras (med andra ord: fullständig borttagning utan möjlighet att få de borttagna posterna återställda).
';
$string['coupon:expiresat'] = 'Kuponger löper ut vid';
$string['coupon:expiresin'] = 'Kuponger förfaller efter';
$string['coupon:extendenrol'] = 'Inskrivning förlängning kuponger';
$string['coupon:extendenrolments'] = 'Generera kuponger för att förlänga kursregistreringar';
$string['coupon:extenrol:summary'] = 'Kupongtyp: {$a->coupontype}<br/>
Antal kuponger att generera: {$a->amount}<br/>
Bakgrund som används för att generera kupong (er): {$a->logo}<br/>
Kuponger genererade av: {$a->owner}<br/>
Utvalda kurser: {$a->courses}<br/>
Förlängningstid: {$a->duration}<br/>
Skicka kuponger på: {$a->senddate}<br/>
Skicka kuponger till: {$a->recipient}<br/><br/>
E-postadress: {$a->emailbody}<br/>
';
$string['coupon:generatecoupons'] = 'Skapa en ny kupong';
$string['coupon:generator:processing'] = 'Vänligen vänta, denna sida kommer automatiskt att uppdateras.';
$string['coupon:inputcoupons'] = 'Använd en kupong för att prenumerera';
$string['coupon:myaddinstance'] = 'Lägg till ett nytt kupongblock på sidan My Moodle';
$string['coupon:send:fail'] = 'Skicka e-post misslyckades! Orsak: {$a}';
$string['coupon:senddate:instant'] = 'Omedelbart';
$string['coupon:timeframe'] = 'Typ';
$string['coupon:type'] = 'Typ';
$string['coupon:type:all'] = 'Alla';
$string['coupon:type:cohort'] = 'Registrering i kohort';
$string['coupon:type:course'] = 'Kursregistrering';
$string['coupon:type:coursegrouping'] = 'Registrering i kursgruppering';
$string['coupon:type:enrolext'] = 'Förlängning av registrering';
$string['coupon:used'] = 'Borttagning';
$string['coupon:used:all'] = 'Alla kuponger';
$string['coupon:used:no'] = 'Oanvända kuponger endast';
$string['coupon:used:yes'] = 'Endast använda kuponger';
$string['coupon:user:heading'] = 'Användarkonfiguration för {$a->firstname} {$a->lastname}';
$string['coupon:user:info'] = 'Använd formuläret nedan för att konfigurera de alternativ och tillgängliga kurser som denna användning kan begära kuponger för';
$string['coupon:viewallreports'] = 'Visa kupongrapporter (för alla kuponger)';
$string['coupon:viewreports'] = 'Visa kupongrapporter för mina kuponger';
$string['coupon_mail_content'] = '<p>Hej {$a->fullname},</p>
<p>Du får det här meddelandet eftersom nya kuponger har skapats.<br/>
Du kan ladda ner kupongerna från lärplattformen.<br /><br />
Klicka på {$a->downloadlink} för att hämta dina kuponger.</p>
<p>Med vänlig hälsning<br /><br />
{$a->signoff}</p>';
$string['coupon_mail_csv_content'] = '
Kära ##to_gender## ##to_name##,<br /><br />

Du har nyligen anmält dig till vår utbildning ##course_fullnames##.
Under kursen har du tillgång till vår online-lärande miljö: ##site_name##.<br /><br />

I denna miljö, förutom kursmaterial, kommer du att ha möjlighet att nätverka med medstudenter.
Kursen börjar med ett antal förberedelseuppdrag, vi ber att ta en titt på dem
senast 3 (arbets)dagar innan kursen börjar.
Både du och läraren kan då på ett anständigt sätt förbereda sig för kursen.<br /><br />

Alla kursmaterial kommer att vara tillgängliga för dig, senast 4 dagar innan kursen börjar.
Det kan alltid hända att läraren begär extra material att läggas till vid ett senare tillfälle, till exempel
efter en fysisk session. Om detta händer kommer du att vara abe för att se detta i inlärningsmiljön
Under mötena får du inget tryckt lektionsmaterial, vi råder dig att ta med en bärbar dator och/eller surfplatta.<br /><br />

Kupongkoden du behöver för att registrera dig är: ##submission_code##<br/><br/>

Denna kupong är personlig och unik, och ger tillgång till lämpliga kurser för din utbildning.
Läs instruktionerna på kupongen noggrant.<br /><br />

Om du har några frågor om att skapa ett konto eller hitta andra problem, kan du kontakta helpdesk.
Information kan hittas på Lärande miljö.
När ingen är tillgänglig för att svara på din fråga, lämna ditt namn, e-postadress och telefonnummer bakom och vi kommer att komma tillbaka till dig som
så snart som möjligt.<br /><br />

Vi önskar dig lycka till på kursen.<br /><br />

Med vänlig hälsning,<br /><br />

##site_name##';
$string['coupon_mail_csv_content_cohorts'] = '
Kära ##to_gender## ##to_name##,<br /><br />

Du har nyligen anmälts till vår utbildning **ANGE UTBILDNINGENS NAMN HÄR**.
Under kursen har du tillgång till vår online-lärande miljö: ##site_name##.<br /><br />

I denna miljö, förutom kursmaterial, kommer du att ha möjlighet att nätverka med medstudenter.
Kursen börjar med ett antal förberedelseuppdrag, vi ber att ta en titt på dem
senast 3 (arbets)dagar innan kursen börjar.
Både du och läraren kan då på ett anständigt sätt förbereda sig för kursen.<br /><br />

Alla kursmaterial kommer att vara tillgängliga för dig, senast 4 dagar innan kursen börjar.
Det kan alltid hända att läraren begär extra material att läggas till vid ett senare tillfälle, till exempel
efter en fysisk session. Om detta händer kommer du att vara abe för att se detta i inlärningsmiljön
Under mötena får du inget tryckt lektionsmaterial, vi råder dig att ta med en bärbar dator och/eller surfplatta.<br /><br />

Kupongkoden du behöver för att registrera dig är: ##submission_code##<br/><br/>

Denna kupong är personlig och unik, och ger tillgång till lämpliga kurser för din utbildning.
Läs instruktionerna på kupongen noggrant.<br /><br />

Om du har några frågor om att skapa ett konto eller hitta andra problem, kan du kontakta helpdesk.
Information kan hittas i vår lärmiljö.
När ingen är tillgänglig för att svara på din fråga, lämna ditt namn, e-postadress och telefonnummer bakom och vi kommer att komma tillbaka till dig som
så snart som möjligt.<br /><br />

Vi önskar dig lycka till på kursen.<br /><br />

Med vänlig hälsning,<br /><br />

##site_name##';
$string['coupon_mail_extend_content'] = 'Kära ##to_gender## ##to_name##,<br /><br />

Du har anmält dig till vår utbildning ##course_fullnames## och har beviljats och förlängning.
Du har redan tillgång till vår online-lärande miljö: ##site_name##.<br /><br />
Din förlängning är ##extensionperiod##.<br /><br />

Du hittar kupongen för att utöka tillgången till kursen bifogad. Denna kupong är personlig och unik, och utökar tillgången till lämpliga kurser för din utbildning.
Läs instruktionerna på kupongen noggrant.<br /><br />

Om du har några frågor om eventuella problem kan du kontakta helpdesk.
Information kan hittas i vår lärmiljö.
När ingen är tillgänglig för att svara på din fråga, lämna ditt namn, e-postadress och telefonnummer bakom och vi kommer att komma tillbaka till dig som
så snart som möjligt.<br /><br />

Med vänlig hälsning,<br /><br />

##site_name##';
$string['coupon_mail_subject'] = 'Moodle-kupong skapad';
$string['coupon_notification_content'] = '<p>Kupongen (s) du begärde har genererats<br/>
Du bör ha fått ett e-postmeddelande som innehåller länken för att ladda ner de genererade kupongerna.<br/>
Du kan också välja att ladda ner dina kuponger direkt genom att klicka på {$a->downloadlink}</p>
';
$string['coupon_notification_subject'] = 'Kuponger genererade!';
$string['coupon_recipients_desc'] = 'Den uppladdade CSV-filen måste innehålla kolumnerna E-mail, Gender, Name, i valfri ordning.<br/>
En kupong skapas för varje person i filen och skickas till personen via e-post.<br/>
Kupongerna skapas av en bakgrundsaktivitet och blir därför <i>inte</i> tillgängliga direkt.
Det kan ta tid att skapa kupongerna, särskilt om filen innehåller många användare.';
$string['coupons:cleaned'] = 'Totalt {$a} kuponger har rengjorts / tagits bort';
$string['coupons:deleted:partial'] = '{$a->r} av {$a->n} kuponger togs inte bort på grund av att de var kopplade till en person.';
$string['coupons:deleted:success'] = 'Kuponger framgångsrikt borttagna';
$string['coupons_generated'] = '<p>Dina kuponger har genererats.<br/>
Du bör ha fått ett e-postmeddelande som innehåller länken för att ladda ner de genererade kupongerna.<br/>
Du kan också välja att ladda ner dina kuponger direkt genom att klicka på {$a}.</p>';
$string['coupons_generated_codes_only'] = '<p>Din(a) kupongkod(er) har genererats.<br/>
Eftersom du har valt att bara generera koder, kommer du inte att få ett e-postmeddelande<br/>
Du kan använda översikten för (o)använda kuponger med ett specifikt filter på batch-ID för att ladda ner en översikt över de genererade koderna.</p>';
$string['coupons_ready_to_send'] = 'Dina kuponger har/har genererats och kommer att skickas på det angivna datumet.<br />
 Du kommer att få ett bekräftelsemeddelande när alla kuponger har skickats.';
$string['coupons_sent'] = 'Dina kuponger har genererats. Inom några minuter kommer du att få ett e-postmeddelande med kupongerna i bilagorna.';
$string['course'] = 'Kurs';
$string['coursecouponsettings'] = 'Inställningar av kurskuponger';
$string['coursecouponsettings_help'] = 'Detta avsnitt är för inställningar som är specifikt relaterade till kurskuponger';
$string['coursegrouping'] = 'Kursgruppering';
$string['coursegrouping-details'] = 'Kursgrupperingsdetaljer';
$string['courseimage'] = 'Kursbild: {$a}';
$string['coursenaming'] = 'Kursnamn';
$string['coursenaming_help'] = 'Den här inställningen anger om vi använder kursens kortnamn eller fullständiga namn';
$string['crcohorts'] = 'Valbara kohorter';
$string['crcohorts_help'] = 'Välj kohorter här som en begäran användare kan begära kuponger för.<br/>
Var medveten om vad som är konfigurerat här! Att ställa in kohorter innebär att användaren kan begära att kohortkuponger genereras.<br/>
';
$string['createtemplate'] = 'Skapa mall';
$string['currentdate'] = 'Aktuellt datum';
$string['dateformat'] = 'Datumformat';
$string['dateformat_help'] = 'Det här är formatet för det datum som ska visas';
$string['dateitem'] = 'Datumpunkt';
$string['dateitem_help'] = 'Detta kommer att vara det datum som skrivs ut på mallen';
$string['days_access'] = '{$a} dagar';
$string['default-coupon-page-template-botleft'] = '<ol>
<li>Skapa ett konto på {site_url}</li>
<li>Du får ett e-postmeddelande med en bekräftelselänk. Klicka på länken för att aktivera ditt konto.</li>
<li>Ange din kupongkod i kupongblocket i Moodle.</li>
<li>Lycka till med kursen!</li>
</ol>';
$string['default-coupon-page-template-botright'] = '<ol>
<li>Logga in på {site_url}</li>
<li>Ange din kupongkod i kupongblocket i Moodle.</li>
<li>Lycka till med kursen!</li>
</ol>';
$string['default-coupon-page-template-main'] = 'Med den här kupongen kan du aktivera åtkomst till följande e-utbildningsmoduler:<br/>
{courses} ({role})<br/><br/>
Du har tillgång till modulen i {accesstime}.<br/><br/>
Använd den här kupongkoden för att aktivera åtkomsten:<br/>
{coupon_code}';
$string['delete:coursegrouping:confirmmessage'] = 'Jag vill ta bort den här kursgrupperingen';
$string['delete:coursegrouping:header'] = 'Bekräfta radering av kursgruppering';
$string['delete:coursegrouping:successmsg'] = 'Kursgruppering raderades med lyckat resultat';
$string['delete:request:confirmmessage'] = 'Jag vill ta bort denna begäran';
$string['delete:request:description'] = 'todo: bör vara renderbar/mallbaserad';
$string['delete:request:header'] = 'Ta bort min kupongbegäran';
$string['delete:request:title'] = 'Ta bort min kupongbegäran';
$string['delete:requestuser:confirmmessage'] = 'Ja, jag vill ta bort den här användaren';
$string['delete:requestuser:description'] = 'Detta kommer att ta bort möjligheten att begära kuponger för användaren <b>{$a->firstname} {$a->lastname}</b>.<br/>
Processen är irreversibel, men du kan alltid konfigurera om den här användaren genom att lägga till honom eller henne till de tillåtna användarna.';
$string['delete:requestuser:header'] = 'Ta bort användare av kupongbegäran';
$string['delete:requestuser:notfound'] = 'Det gick inte att hitta användaren som får begära kuponger. Länken kan vara inaktuell.';
$string['deletecertpage'] = 'Ta bort sida';
$string['deleteconfirm'] = 'Ta bort bekräftelse';
$string['deletecoupons'] = 'Ta bort kuponger';
$string['deletecouponsconfirm'] = 'Du kommer nu att ta bort flera kuponger. Observera att denna destruktiva åtgärd inte kan ångras.<br/>Är du säker på att du vill fortsätta?';
$string['deleteelement'] = 'Ta bort element';
$string['deleteelementconfirm'] = 'Är du säker på att du vill ta bort det här elementet?';
$string['deleteissuedcertificates'] = 'Radera utfärdade certifikat';
$string['deletepageconfirm'] = 'Är du säker på att du vill ta bort denna sida?';
$string['deletetemplateconfirm'] = 'Är du säker på att du vill ta bort denna mall?';
$string['description'] = 'Beskrivning';
$string['download-sample-csv'] = 'Ladda ner exempel på CSV-fil';
$string['downloadcoupons:buttontext'] = 'Klicka här för att starta nedladdningen';
$string['downloadcoupons:text'] = '<div>Du kan ladda ner dina kuponger genom att klicka på länken nedan.<br/>
Observera att du bara kan ladda ner detta arkiv eller PDF <i>en gång</i><br/>
När du har laddat ner den relaterade filen <i>kommer</i> tas bort.<br/>
{$a}
</div>';
$string['duplicate'] = 'Duplicera';
$string['duplicateconfirm'] = 'Duplicerad bekräftelse';
$string['duplicatetemplateconfirm'] = 'Är du säker på att du vill kopiera den här mallen?';
$string['editcohortcoupon:add:desc'] = 'Lägg till följande kohorter till denna kupong';
$string['editcohortcoupon:known'] = 'Befintliga kupongkohorter';
$string['editcohortcoupon:known:desc'] = 'Avmarkera befintliga kohorter för denna kupong som inte bör behållas';
$string['editcohorts'] = 'Redigera kupongkohorter';
$string['editcoursecoupon:add:desc'] = 'Lägg till följande kurser till den här kupongen';
$string['editcoursecoupon:known'] = 'Befintliga kupongkurser';
$string['editcoursecoupon:known:desc'] = 'Avmarkera de befintliga kurserna för denna kupong som inte ska behållas';
$string['editcourses'] = 'Redigera kupongkurser';
$string['editelement'] = 'Redigera element';
$string['edittemplate'] = 'Redigera mall';
$string['element:bgimage'] = 'Bakgrundsbild';
$string['element:border'] = 'Kant';
$string['element:code'] = 'Kupongkod';
$string['element:cohort'] = 'Kohortnamn';
$string['element:course'] = 'Kursnamn';
$string['element:date'] = 'Datum';
$string['element:image'] = 'Bild';
$string['element:personname'] = 'Namn (person)';
$string['element:qrcode'] = 'QR-kod';
$string['element:text'] = 'Text';
$string['element:text:templatevars'] = 'Definiera ditt textblock nedan. Du kan använda följande valfria mallade variabler: {$a}';
$string['elementheight'] = 'Höjd';
$string['elementheight_help'] = 'Ange elementets höjd. Om \'0\' tillåts beräknas det automatiskt.';
$string['elementname'] = 'Grundämnets namn';
$string['elementname_help'] = 'Det här är namnet som används för att identifiera elementet när ett certifikat redigeras. Obs! Det här visas inte i PDF- filen.';
$string['elementplugins'] = 'Insticksprogram för element';
$string['elements'] = 'Element';
$string['elements_help'] = 'Det här är listan med element som kommer att visas på certifikatet.

Observera: Elementen återges i denna ordning. Ordningen kan ändras med hjälp av pilarna bredvid varje element.';
$string['elementwidth'] = 'Bredd';
$string['elementwidth_help'] = 'Ange elementets bredd. Om \'0\' tillåts beräknas det automatiskt.';
$string['email:templatevars'] = 'Definiera ditt e-postinnehåll nedan. Du kan använda följande valfria mallade variabler: {$a}';
$string['emailbody'] = 'E-postkropp';
$string['enrolperiod:extension'] = 'för perioden {$a}';
$string['enrolperiod:indefinite'] = '<i>Obestämd</i>';
$string['err:batchid'] = 'Batchnamnet används redan. Välj ett annat namn eller lämna fältet tomt.';
$string['err:bulkaction:typ:diff:msg'] = 'Bulkåtgärden kan inte slutföras på grund av att de valda kupongerna har olika typer.<br/>Detta händer när några av de utvalda kupongerna har kursuppdrag, medan några av de andra kupongerna har kohortuppdrag.';
$string['err:bulkaction:typ:diff:title'] = 'Kan inte slutföra bulkåtgärd';
$string['err:choose:atleastone'] = 'Välj en kurs';
$string['err:choose:maxamount'] = 'Du får bara välja totalt {$a} banor';
$string['err:codesize:left'] = 'Kodstorleksfel: för {$a->want} kuponger av {$a->size} tecken har vi {$a->left} platser kvar (med tanke på de aktuella teckenalternativen)';
$string['err:coupon:editcohorts:nclaimed'] = 'Kan inte redigera kupongkohorter: {$a->claimed} kuponger har redan hävdats.';
$string['err:coupon:editcohorts:ntypes'] = 'Kan inte redigera kupongkohorter: ditt val innehåller också kuponger av följande typer: {$a}.';
$string['err:coupon:editcourses:nclaimed'] = 'Kan inte redigera kupongkurser: {$a->claimed} kuponger har redan hävdats.';
$string['err:coupon:editcourses:ntypes'] = 'Kan inte redigera kupongkurser: ditt val innehåller också kuponger av följande typer: {$a}.';
$string['err:coupon:generic'] = 'Något gick fel. Kontakta systemadministratören';
$string['err:download-not-exists'] = 'Arkivet du vill ladda ner finns inte längre<br/>
Förmodligen har du redan laddat ner arkivet.<br/>
Om du är helt säker på att du har <i>inte</i> laddade ner de genererade kupongerna själv, kontakta systemadministratören.';
$string['err:editcoupon:notcohortcoupon'] = 'Implicerad kupong är inte en kohorttypkupong: kan inte fortsätta';
$string['err:editcoupon:notcoursecoupon'] = 'Implicerad kupong är inte en kupong av kurstyp: kan inte fortsätta';
$string['err:expiration:date'] = 'Utgångsdatum är ogiltigt (måste vara efter {$a})';
$string['err:flags:nonumericonly'] = 'Nummer endast kupongkoder inte tillåtna';
$string['err:idnumber-not-unique'] = 'ID-numret måste vara unikt';
$string['err:myrequests:finalized'] = 'Denna kupongförfrågan har redan slutförts.';
$string['err:not-a-requestuser'] = 'Du har inte tillräckliga rättigheter för att komma åt denna sida';
$string['err:overflow'] = 'Mer än {$a} resultat hittades för din sökning: begränsa din sökning';
$string['err:revert:params'] = 'Otillräckliga parametrar anges (förvänta: procid eller modid)';
$string['err:revertcohortmod:sourcecohortnotexists'] = 'Kan inte återställa: ursprungliga kohorten finns inte längre';
$string['err:revertcohortmod:targetcohortnotexists'] = 'Kan inte återgå: målkohorten finns inte längre';
$string['err:revertcoursemod:sourcecoursenotexists'] = 'Kan inte återställa: Originalkursen finns inte längre';
$string['err:revertcoursemod:targetcoursenotexists'] = 'Kan inte återställa: målkursen finns inte längre';
$string['err:tab:enablemycouponsforru'] = '"Mina kuponger" är inte aktiverat för visning.';
$string['err:tab:enablemyprogressforru'] = 'Aktivera "mina framsteg"';
$string['err:template:delete'] = 'Mallen kunde inte tas bort';
$string['err:template:duplicate'] = 'Mallen kunde inte dupliceras';
$string['error:already-enrolled-in-cohorts'] = 'Du har redan blivit inskriven i alla kohorter';
$string['error:already-enrolled-in-courses'] = 'Du har redan anmält dig till alla kurser';
$string['error:alternative_email_invalid'] = 'Om du har markerat \'använd alternativ e-post\' bör detta fält innehålla en giltig e-postadress.';
$string['error:alternative_email_required'] = 'Om du har markerat \'använd alternativ e-post\' krävs detta fält.';
$string['error:cohort-not-found'] = 'Kohorten hittades inte';
$string['error:cohort_sync'] = 'Ett fel uppstod vid försök att synkronisera kohorterna. Kontakta support.';
$string['error:coupon:generator'] = 'Fel uppstod i generatorn:<br/>{$a}';
$string['error:coupon_already_used'] = 'Kupongen med denna kod har redan använts.';
$string['error:coupon_already_used_other'] = 'Kupongen med denna kod har redan använts av någon annan.';
$string['error:coupon_already_used_self'] = 'Kupongen med denna kod har redan använts av dig.';
$string['error:coupon_amount-recipients-both-set'] = 'Ange ett antal kuponger för att generera ELLER en csv lista över mottagare.';
$string['error:coupon_amount-recipients-both-unset'] = 'Antingen detta fält eller fältet Mottagare måste anges.';
$string['error:coupon_amount_too_high'] = 'Ange en amonut mellan {$a->min} och {$a->max}.';
$string['error:coupon_reserved'] = 'Kupongen med denna kod har reserverats för en annan användare.';
$string['error:course-coupons-not-copied'] = 'Ett fel uppstod när du försökte kopiera kupongkurser till den nya tabellen coupon_courses. Vänligen kontakta support.';
$string['error:course-not-found'] = 'Kursen kunde inte hittas.';
$string['error:group-not-found'] = 'Kunde inte hitta gruppen';
$string['error:grouping-not-found'] = 'Gruppering hittades inte';
$string['error:invalid_coupon_code'] = 'Du har angett en ogiltig kupongkod.';
$string['error:invalid_email'] = 'Ange en giltig e-postadress.';
$string['error:missing_cohort'] = 'Kohorten/kohorterna som är kopplade till denna kupong finns inte längre. Vänligen kontakta support.';
$string['error:missing_course'] = 'Kursen som är länkad till denna kupong finns inte längre. Vänligen kontakta support.';
$string['error:missing_group'] = 'Gruppen/grupperna som är länkade till den här kupongen finns inte längre. Vänligen kontakta support.';
$string['error:moodledata_not_writable'] = 'Din moodledata/coupon_logos-mapp är inte skrivbar. Fixa dina behörigheter.';
$string['error:myrequests:user'] = 'Du får inte utföra denna begäran för en annan persons räkning.';
$string['error:no-more-course-choices'] = 'Du har inga fler kurser att välja mellan.<br/>
Det ser ut som du redan är inskriven i alla kurser denna kupong är giltig för.<br/>
<br/>Om du tycker att detta är fel, kontakta systemadministratören.';
$string['error:no_coupons_submitted'] = 'Ingen av dina kuponger har använts ännu.';
$string['error:nopermission'] = 'Du har inte tillåtelse att göra detta';
$string['error:numeric_only'] = 'Detta fält måste vara numeriskt.';
$string['error:plugin_disabled'] = 'Cohort_ sync- insticksprogrammet har inaktiverats. Vänligen kontakta support.';
$string['error:recipients-columns-missing'] = 'Filen kunde inte valideras. Är du säker på att du har angett rätt kolumner och separator?<br/>
Följande kolumner <i>måste</i> vara närvarande i den första raden med namnet exakt som anges: {$a}';
$string['error:recipients-email-invalid'] = 'E- postadressen {$a->email} är ogiltig. Rätta den i csv- filen.';
$string['error:recipients-empty'] = 'Vänligen ange minst en användare.';
$string['error:recipients-extension'] = 'Du kan bara ladda upp .csv-filer.';
$string['error:recipients-invalid'] = 'Filen kunde inte valideras. Är du säker på att du har angett rätt kolumner och separator?';
$string['error:recipients-max-exceeded'] = 'Din csv-fil har överskridit maximalt 10.000 kuponganvändare. Vänligen begränsa den.';
$string['error:required'] = 'Detta fält är obligatoriskt.';
$string['error:sessions-expired'] = 'Din session har gått ut. Försök igen.';
$string['error:unable_to_enrol'] = 'Ett fel uppstod när du försökte anmäla dig till den nya kursen. Vänligen kontakta support.';
$string['error:validate-courses'] = 'Fel vid kursvalidering:
{$a}';
$string['error:validate-groupings'] = 'Gruppering av valideringsfel:<br/>{$a}';
$string['error:wrong_code_length'] = 'Vänligen ange ett nummer mellan 6 och 32.';
$string['error:wrong_doc_page'] = 'Du försöker komma åt en sida som inte finns.';
$string['error:wrong_image_size'] = 'Den uppladdade bakgrunden har inte önskad storlek. Ladda upp en bild med ett förhållande på 210 mm x 297 mm.';
$string['event:coupon:cohortreplaced'] = 'Kupongkohort ersätts';
$string['event:coupon:coursereplaced'] = 'Kupongkurs ersatt';
$string['event:coupon:used'] = 'Kupongen löstes in';
$string['eventelementcreated'] = 'Mallelement skapat';
$string['eventelementdeleted'] = 'Mallelement borttaget';
$string['eventelementupdated'] = 'Mallelement uppdaterat';
$string['eventpagecreated'] = 'Mallsida skapad';
$string['eventpagedeleted'] = 'Mallsida raderad';
$string['eventpageupdated'] = 'Mallsidan uppdaterad';
$string['eventtemplatecreated'] = 'Mall skapad';
$string['eventtemplatedeleted'] = 'Mall borttagen';
$string['eventtemplateupdated'] = 'Mallen uppdaterad';
$string['exampledatawarning'] = 'Några av dessa värden kan bara vara ett exempel för att säkerställa att placeringen av elementen är möjlig.';
$string['excluding'] = 'med undantag av {$a}';
$string['expiration:date'] = 'Datum';
$string['expiration:duration'] = 'Varaktighet';
$string['expiration:none'] = 'Inga';
$string['expirydate'] = 'Utgångsdatum';
$string['extendaccess'] = '{$a} extra';
$string['extendenrol:abort-no-users'] = 'Fel: Inga användare har hittats för vilka inskrivningar kan förlängas<br/>
Användare kan antingen alla vara inskrivna på obestämd tid eller inga användare finns för denna kurs / dessa kurser.';
$string['extendusers:recipient'] = 'Mottagare';
$string['extendusers:recipient:me'] = 'Själv';
$string['extendusers:recipient:users'] = 'Indikerad(a) användare';
$string['extendusers:recipient_help'] = 'Den här inställningen anger vem som ska få kupongkoderna eller filerna';
$string['findbatches:noselectionstring'] = 'Inga batcher har valts ännu';
$string['findbatches:placeholder'] = '... välj batcher ...';
$string['findcohortcourses:noselectionstring'] = 'Inget urval ännu';
$string['findcohorts:noselectionstring'] = 'ingen(a) kohort(ar) ännu';
$string['findcohorts:placeholder'] = '... välj kohort(ar) ...';
$string['findcourses'] = 'Tillåtna kurser';
$string['findcourses:noselectionstring'] = 'Inga kurser har valts ännu';
$string['findcourses:placeholder'] = '... välj kurs(er) ...';
$string['findcourses_help'] = 'Kurserna som väljs / läggs till här kommer att vara de enda kurser som användaren kommer att tillåtas att generera kuponger för<br/>
Lägg märke till dig <i>har</i> för att göra ett val. Det är inte möjligt att lämna fältet tomt, vilket gör att alla kurser kan väljas';
$string['findusers:noselectionstring'] = 'ingen användare vald ännu';
$string['findusers:placeholder'] = '... välj användare ...';
$string['font'] = 'Teckensnitt';
$string['font_help'] = 'Teckensnittet som används när elementet genereras.';
$string['fontcolour'] = 'Färg';
$string['fontcolour_help'] = 'Färgen på typsnittet.';
$string['fontsize'] = 'Storlek';
$string['fontsize_help'] = 'Storleken på teckensnittet i punkter.';
$string['forcelogo_exp'] = '<i>Om logotypval är inaktiverat för den här användaren <b>måste</b> välj en standardlogotyp i rullgardinsmenyn för att gälla för alla kuponger som begärs av den här användaren</i>';
$string['forcerole_exp'] = '<i>Om rollval är inaktiverat för den här användaren <b>måste</b> Välj en standardroll i rullgardinsmenyn för att gälla för alla kuponger som begärs av den här användaren</i>';
$string['generator:export:mail:body'] = 'Kära {$a->fullname},<br /><br />
Du får detta meddelande eftersom det har nyligen genererats kuponger.<br/>
Kupongerna kan laddas ner från {$a->downloadlink} (kräver inloggning till Moodle).<br />
Observera att den här länken bara kan användas en gång. När du har laddat ner de genererade kupongerna kan den här länken inte längre användas.<br />
Med vänlig hälsning,<br /><br />
{$a->signoff}';
$string['generator:export:mail:subject'] = 'Kuponger redo för nedladdning';
$string['generator:extendenrolment:invalidcourse'] = 'Ogiltig kurs';
$string['generator:uselogo'] = 'Skapa PDF med en logotyp (och statiska texter)';
$string['generator:usetemplate'] = 'Skapa PDF från en mall';
$string['generatorsettings'] = 'Inställningar av kodgenerator';
$string['generatortype'] = 'Källmetod';
$string['heading:administration'] = 'Hantera';
$string['heading:amountForm'] = 'Inställningar av belopp';
$string['heading:cohortandvars'] = 'Välj kupongvariabler, kohort(er) och kursinskrivningsvariabler';
$string['heading:cohortlinkcourses'] = 'Länka kurser till kohort(s)';
$string['heading:coupon_type'] = 'Typ av kupong';
$string['heading:courseandvars'] = 'Välj kupongvariabler, kurs(er) och kursinskrivningsvariabler';
$string['heading:coursegroupingandvars'] = 'Välj kupongvariabler, kursgruppering och inskrivningsvariabler';
$string['heading:coursegroups'] = 'Koppla kursgrupper till utvalda kurser';
$string['heading:csvForm'] = 'CSV-inställningar';
$string['heading:expiration_settings'] = 'Utgångsinställningar';
$string['heading:extendenrolment'] = 'Anmälningsförlängning';
$string['heading:general_settings'] = 'Senaste inställningar';
$string['heading:generatecoupons'] = 'Generera kuponger';
$string['heading:generatormethod'] = 'Välj hur du vill generera kupongerna';
$string['heading:imageupload'] = 'Ladda upp bild';
$string['heading:info'] = 'Inlägg';
$string['heading:input_cohorts'] = 'Välj kohort(er)';
$string['heading:input_coupon'] = 'Ange kupongkod';
$string['heading:input_course'] = 'Välj kurs(er)';
$string['heading:input_groups'] = 'Välj grupper';
$string['heading:inputcoupons'] = 'Ange kupongkod';
$string['heading:label_instructions'] = 'Anvisningar';
$string['heading:mailsettings'] = 'E-postinställningar';
$string['heading:manualForm'] = 'Manuella inställningar';
$string['height'] = 'Höjd';
$string['height_help'] = 'PDF-sidans höjd i mm. Ett A4-ark är 297 mm högt, medan Letter-formatet är 279 mm högt.';
$string['here'] = 'här';
$string['image'] = 'Bild';
$string['import:voucher:confirm'] = 'Importera data från block_voucher';
$string['import:voucher:desc'] = 'Importera alla tillgängliga och tillämpliga kupongdata från block_voucher.<br/>
Vi kommer att (försöka) importera alla kuponger, länkade kurs / kohortdata, e-postmallar och PDF-mallar, även om
vi kan <i>inte</i> garantera en fullständig import utan fel.<br/>
Importera de grundläggande rabattkoderna och länkade data är dock mest sannolikt att lyckas utan problem.';
$string['indefinite'] = 'Obestämd';
$string['intfsettings'] = 'Gränssnittsinställningar';
$string['invalidcode'] = 'Ogiltig kod angiven.';
$string['invalidcolour'] = 'Ogiltig färg vald, ange ett giltigt HTML-färgnamn, eller en sexsiffrig eller tresiffrig hexadecimal färg.';
$string['invalidelementwidthorheightnotnumber'] = 'Ange ett giltigt nummer.';
$string['invalidelementwidthorheightzeroallowed'] = 'Ange ett tal som är större än eller lika med 0.';
$string['invalidelementwidthorheightzeronotallowed'] = 'Ange ett tal som är större än 0.';
$string['invalidheight'] = 'Höjden måste vara ett giltigt tal större än 0.';
$string['invalidmargin'] = 'Marginalen måste vara ett giltigt tal större än 0.';
$string['invalidposition'] = 'Välj ett positivt nummer för position {$a}.';
$string['invalidwidth'] = 'Bredden måste vara ett giltigt tal större än 0.';
$string['knowncourses'] = 'Kända kurser';
$string['label:alternative_email'] = 'Alternativ e-post';
$string['label:alternative_email_help'] = 'Skicka kuponger som standard till den här e-postadressen.';
$string['label:api_enabled'] = 'Aktivera API';
$string['label:api_enabled_desc'] = 'Kupong-API:t gör det möjligt att skapa kuponger från ett externt system.';
$string['label:api_password'] = 'API Lösenord';
$string['label:api_password_desc'] = 'Lösenordet som kan användas för att generera en kupong med hjälp av API.';
$string['label:api_user'] = 'API-användare';
$string['label:api_user_desc'] = 'Användarnamnet som kan användas för att generera en kupong med hjälp av API.';
$string['label:batchid'] = 'Batchnamn';
$string['label:batchid_help'] = 'Ge batchen ett namn så att du kan identifiera den senare.<br/>
Batchnamnet gör det lättare att hitta de skapade kupongerna igen.<br/>
Om du inte anger ett namn skapas det automatiskt.';
$string['label:buttonclass'] = 'Knapp/länk klass';
$string['label:buttonclass_desc'] = 'Välj knappklass; detta påverkar hur länkar visas';
$string['label:ccactivatesuspended'] = 'Återaktivera avstängda anmälningar (endast kurskuponger)?';
$string['label:ccactivatesuspended_help'] = 'Om en användare försöker lösa in en kupongkod och redan har en <i>avstängd</i> registrering på kursen justerar och återaktiverar den här inställningen registreringen. Startdatumet och längden justeras också vid behov. Om inställningen är av ändras inte avstängda registreringar.';
$string['label:ccupdateactiveenrolments'] = 'Uppdatera aktivera inskrivningar?';
$string['label:ccupdateactiveenrolments_help'] = 'När det är aktiverat kommer befintliga inskrivningar att uppdateras (det vill säga detaljerna för inskrivningen, till exempel start- och slutdatum, uppdateras om tillämpligt)';
$string['label:claimworkflow'] = 'Kupong hävdar arbetsflöde';
$string['label:claimworkflow_help'] = 'Den här inställningen ändrar sättet att göra anspråk på kuponger. För tillfället fungerar det ENDAST för kuponger av kurstyp. Definierade arbetsflöden:<br/>{$a}';
$string['label:cleanupage'] = 'Högsta ålder?';
$string['label:cleanupage_help'] = 'Ange maximal ålder för en oanvänd kupong innan den tas bort';
$string['label:cohort'] = 'Kohort';
$string['label:connected_courses'] = 'Ansluten(a) kurs(er)';
$string['label:coupon_amount'] = 'Antal kuponger';
$string['label:coupon_amount_help'] = 'Det här är antalet kuponger som kommer att genereras. Använd fältet ELLER fältmottagarna, inte båda.';
$string['label:coupon_code'] = 'Kupongkod';
$string['label:coupon_code_flags'] = 'Kodgeneratorflaggor';
$string['label:coupon_code_flags_help'] = 'Välj standardteckenuppsättning att använda när kupongkoder genereras';
$string['label:coupon_code_help'] = 'Kupongkoden är den unika koden som är kopplad till varje enskild kupong. Du kan hitta denna kod på din kupong.';
$string['label:coupon_code_length'] = 'Kodlängd';
$string['label:coupon_code_length_help'] = 'Antal tecken i kupongkoden.';
$string['label:coupon_cohorts'] = 'Kohort( er)';
$string['label:coupon_cohorts_help'] = 'Välj en eller flera kohorter som dina användare kommer att vara inskrivna i.';
$string['label:coupon_connect_course'] = 'Lägg till kurs(er)';
$string['label:coupon_connect_course_help'] = 'Välj alla kurser du vill lägga till i kohorten.
 <br /><b><i>Not: </i></b>Alla användare som redan är inskrivna i denna kohort kommer också att vara inskrivna i de utvalda kurserna!';
$string['label:coupon_courses'] = 'Kurs(er)';
$string['label:coupon_courses_help'] = 'Välj de kurser som dina användare kommer att vara inskrivna i.';
$string['label:coupon_email'] = 'E-postadress';
$string['label:coupon_email_help'] = 'Detta är e-postadressen som de genererade kupongerna kommer att skickas till.';
$string['label:coupon_groups'] = 'Lägg till grupp( er)';
$string['label:coupon_groups_help'] = 'Välj de grupper du vill att dina användare ska vara inskrivna i när du anmäler dig till kurserna.';
$string['label:coupon_recipients'] = 'Mottagare';
$string['label:coupon_recipients_help'] = 'Med det här fältet kan du ladda upp en csv-fil med användare.';
$string['label:coupon_recipients_txt'] = 'Mottagare';
$string['label:coupon_recipients_txt_help'] = 'I det här fältet kan du göra dina slutliga ändringar i den uppladdade csv-filen.';
$string['label:coupon_role'] = 'Roll';
$string['label:coupon_role_help'] = 'Välj vilken roll kuponger ska konfigureras med eller lämna tomma för den konfigurerade standarden (vanligtvis student).';
$string['label:coupon_type'] = 'Generera kupong(er) för';
$string['label:coupon_type_help'] = 'Kupongerna kommer att genereras baserat på antingen kursen eller en eller flera kohorter.';
$string['label:coursedisplay'] = 'Namngivning av kursvisning';
$string['label:coursedisplay_help'] = 'Kursnamn visas i olika (kupong) översikter med den konfigurerade namngivningskonventionen';
$string['label:coursefullname'] = 'Fullständigt namn (er)';
$string['label:coursenameappendidnumber'] = 'Inkludera id- nummer i kursvisningens namngivning?';
$string['label:coursenameappendidnumber_help'] = 'Om den är inställd kommer kursens id-nummer, om det finns, att läggas till i kursnamnet.';
$string['label:courseshortname'] = 'Kursens korta namn';
$string['label:current_image'] = 'Nuvarande kupong bakgrund';
$string['label:date_send_coupons'] = 'Skicka datum';
$string['label:date_send_coupons_help'] = 'Datum då kupongerna kommer att skickas till mottagaren (s).';
$string['label:defaultenrolmentperiod'] = 'Inskrivningsperiod som standard';
$string['label:defaultenrolmentperiod_help'] = 'Ställ in till 0 för obegränsad registrering';
$string['label:defaultgeneratecodesonly'] = 'Standard för "endast generera koder"';
$string['label:defaultgeneratecodesonly_help'] = 'Detta kommer att fungera som standardinställningen för generatorn för "endast generera koder"';
$string['label:defaultlogo'] = 'Förvald logotyp';
$string['label:defaultlogo_help'] = 'Välj den logotyp som kommer att tvingas på alla kuponger för den här användaren';
$string['label:defaultrole'] = 'Förvald roll';
$string['label:defaultrole_help'] = 'Detta kommer att vara standardrollen som användarna kommer att tilldelas när de hävdar en kupong';
$string['label:displayinputhelp'] = 'Visa hjälptext för kuponginmatning';
$string['label:displayinputhelp_help'] = 'Aktivera alternativet för att visa en text för slutanvändare ovanför kuponginmatningsfältet.';
$string['label:displayregisterhelp'] = 'Visa hjälptext för registrering';
$string['label:displayregisterhelp_help'] = 'Aktivera det här alternativet för att visa en hjälptext för registrering för den icke-registrerade slutanvändaren.<br/>
Detta kommer att visa en kort förklaring ovanför länken i blocket användare kan klicka för att registrera ett nytt konto med en kupongkod.';
$string['label:email_body'] = 'E-postmeddelande';
$string['label:email_body_help'] = 'E-postmeddelandet som kommer att skickas till mottagarna av kupongerna.';
$string['label:enablecleanup'] = 'Aktivera rengöring av oanvända kuponger?';
$string['label:enablecleanup_help'] = 'Markera det här alternativet för att automatiskt rensa (ta bort) oanvända kuponger';
$string['label:enableeditcohorts'] = 'Aktivera byte av kohortkuponger?';
$string['label:enableeditcohorts_help'] = 'När det är aktiverat får kohortkuponger som har varit oanvända redigeras. Det betyder att kohortreferenserna för dessa kuponger kan ändras.<br/><strong>Var försiktig detta är avancerat beteende och kan leda till oväntade biverkningar, beroende på hur kuponger används.</strong>';
$string['label:enableeditcourses'] = 'Aktivera byte av kurskuponger?';
$string['label:enableeditcourses_help'] = 'Om det är aktiverat får kurskuponger som har varit oanvända redigeras. Det betyder att kursreferenserna för dessa kuponger kan ändras.<br/><strong>Var försiktig detta är avancerat beteende och kan leda till oväntade biverkningar, beroende på hur kuponger används.</strong>';
$string['label:enablemycouponsforru'] = 'Aktivera "mina kuponger"';
$string['label:enablemycouponsforru_help'] = 'Denna inställning aktiverar / inaktiverar en tabell för begäran användare där de kan se kuponger längs
med sin status (använd/oanvänd) och annan information';
$string['label:enablemyprogressforru'] = 'Aktivera "mina framsteg"';
$string['label:enablemyprogressforru_help'] = 'Den här inställningen aktiverar/inaktiverar en förloppsrapport för användare som begär kupongkoder
som ägs av dem.';
$string['label:enrolment_period'] = 'Anmälningsperiod';
$string['label:enrolment_period_help'] = 'Period (i dagar) kommer användaren att vara inskriven i kurserna. Om den är inställd på 0 kommer inget slut att utfärdas.';
$string['label:enrolment_perioddefault'] = 'Standard anmälningstid';
$string['label:enter_coupon_code'] = 'Vänligen ange din kupongkod här';
$string['label:extendperiod'] = 'Förlängning av inskrivningsperioden';
$string['label:extendperiod:desc'] = 'Anpassa den valfria förlängningsperioden nedan. If <i>inte</i> aktiverad eller inställd på 0, kommer inskrivning att bli obestämd inskrivning';
$string['label:extendusers:desc'] = 'Välj en eller flera användare nedan.<br/>
Du kommer bara att se användare som har <i>handbok</i> inskrivning och har slutdatum satt till sina inskrivningar.';
$string['label:font'] = 'Teckensnitt att använda för PDF';
$string['label:font_help'] = 'Välj det teckensnitt som ska användas när PDF: n genereras. I de flesta fall är standardinställningarna tillräckliga.<br/>
Om du behöver särskilt språkstöd (cyrillisk, arabisk, farsi, etc), kanske du vill välja ett annat teckensnitt.
';
$string['label:forceenableemailregistration'] = 'Tvinga aktivera självregistrering via e-post';
$string['label:forceenableemailregistration_help'] = 'Om aktiverat, kommer detta att tillåta människor att registrera sig via e-postautentisering, även om detta är inaktiverat som självregistreringsmetod.';
$string['label:courses_to_show_in_findcourses_dropdown'] = 'Kurser som ska visas i rullgardinsmenyn';
$string['label:courses_to_show_in_findcourses_dropdown_help'] = 'Ange ID för de kurser som ska visas i rullgardinsmenyn. Skilj flera ID:n åt med kommatecken.<br><br>
<b>Exempel:</b> 123,2,1,5,45';
$string['label:forcelogo'] = 'Tvingad logotyp';
$string['label:forcelogo_help'] = 'Välj den logotyp som kommer att tvingas på alla kuponger för den här användaren';
$string['label:forcerole'] = 'Tvungen roll';
$string['label:forcerole_help'] = 'Välj den roll som kommer att tvingas på alla kuponger för den här användaren';
$string['label:generate_pdfs'] = 'Skapa separata PDF-filer';
$string['label:generate_pdfs_help'] = 'Du kan välja här om du vill ta emot dina kuponger i antingen en enda fil eller varje kupong i en separat PDF-fil.';
$string['label:generatecodesonly'] = 'Skapa endast koder';
$string['label:generatecodesonly_help'] = 'Om du aktiverar det här alternativet genereras endast koder.<br/>
Detta innebär att hela utskicksalternativet och skapa PDF-filer kommer att hoppas över!';
$string['label:groupingselectactiveonly'] = 'Endast aktiva anmälningar?';
$string['label:groupingselectactiveonly_help'] = 'Om det inte är markerat kommer alla kurser att kontrolleras för inskrivningar, inklusive aktiva.<br/>
Detta innebär att även inaktiva / utgångna anmälningar kommer att räknas mot de kurser som användaren löser in kupongen är inskriven i.<br/>
Alla kurser den inlösande personen kan välja kommer att kompenseras för kurser han eller hon är alreay inskriven i';
$string['label:hidetabs'] = 'Flikar att dölja';
$string['label:hidetabs_help'] = 'Välj de flikar du inte använder och vill dölja från gränssnittet.';
$string['label:image'] = 'Kupong bakgrund';
$string['label:image_desc'] = 'Bakgrund som ska placeras i de genererade kupongerna';
$string['label:info_coupon_cohort_courses'] = 'Information på sidan: Kohortkurser';
$string['label:info_coupon_cohorts'] = 'Information på sidan: Välj kohorter';
$string['label:info_coupon_confirm'] = 'Information på sidan: Bekräfta kupong';
$string['label:info_coupon_course'] = 'Information på sidan: Välj kurs';
$string['label:info_coupon_course_groups'] = 'Information på sidan: Välj kursgrupper';
$string['label:info_coupon_type'] = 'Information på sidan: Välj kupongtyp';
$string['label:info_desc'] = 'Informationen som visas ovanför formuläret.';
$string['label:info_imageupload'] = 'Information på sidan: Ladda upp bild';
$string['label:logo'] = 'Kuponglogotyp/bakgrund';
$string['label:mailusers'] = 'Skicka kuponger via e-post till utvalda kursdeltagare.';
$string['label:max_coupons'] = 'Maximala kuponger';
$string['label:max_coupons_desc'] = 'Antal kuponger som kan skapas på en gång.';
$string['label:no_courses_connected'] = 'Det finns inga kurser kopplade till denna kohort.';
$string['label:no_groups_selected'] = 'Det finns inga grupper kopplade till dessa kurser ännu.';
$string['label:personalsendpdf'] = 'Skicka PDF med personliga kuponger?';
$string['label:personalsendpdf_help'] = 'Om aktiverat kommer detta att inkludera PDF-filen när du skickar kuponger till personliga mottagare.<br/>
Observera att när detta är inaktiverat, e-post för mottagare av personliga kuponger <i>bör</i> ha ett kupongkodsfält/mallvariabel.<br/>
Om den här mallvariabeln saknas och ingen PDF skickas med, skulle mottagaren inte veta vilken kupongkod som ska anges.
';
$string['label:redirect_url'] = 'Omdirigera URL';
$string['label:redirect_url_help'] = 'Destinationen användare kommer att skickas till efter att ha angett sin kupongkod.';
$string['label:renderqrcode'] = 'Använd QR-kod?';
$string['label:renderqrcode_help'] = 'Aktivera eller inaktivera det här alternativet för att inkludera QR-koder i den genererade PDF-filen.';
$string['label:selected_cohort'] = 'Utvalda kohort(er)';
$string['label:selected_courses'] = 'Utvalda kurser';
$string['label:selected_groups'] = 'Valda grupp(er)';
$string['label:seperatepersonalcoupontab'] = 'Lägg till separat personlig kupongflik?';
$string['label:seperatepersonalcoupontab_help'] = 'Om aktiverat kommer detta att innehålla en extra flik som är specifik för personliga kuponger.<br/>
Naturligtvis kommer standardanvända / oanvända kupongflikar att vara tillgängliga oavsett vad och personliga kuponger <i>kommer</i> alltid vara tillgänglig på dessa flikar.<br/>
Därför påverkar den här inställningen inte de använda / oanvända kupongflikarna.
';
$string['label:showform'] = 'Generatoralternativ';
$string['label:type_cohorts'] = 'Inskrivning i kohort(er)';
$string['label:type_course'] = 'Kursanmälan';
$string['label:type_coursegrouping'] = 'Kursgruppering (välj X av Y-kurser för att anmäla dig)';
$string['label:use_alternative_email'] = 'Skicka till alternativ e-post';
$string['label:use_alternative_email_help'] = 'När den är markerad kommer den som standard att använda den e-postadress som anges i fältet Alternativ e-post.';
$string['label:useloginlayoutonsignup'] = 'Använda "inloggning" sidlayout vid intern registrering?';
$string['label:useloginlayoutonsignup_help'] = 'Om aktiverat, kommer detta att använda standard "logga in" sidlayout på den interna registreringssidan.<br/>
Detta innebär att registreringssidan är avskalad av alla sidhuvuden och sidfötter, och ger bara registreringsformuläret själv.';
$string['label:users'] = 'Användare( er)';
$string['label:wf2abortifanyenrolled'] = 'Arbetsflöde 2: Avbryt bearbetning om inte alla är inskrivna?';
$string['label:wf2abortifanyenrolled_help'] = 'När du använder arbetsflöde 2 anger den här inställningen om vi avbryter processen (därav inte göra anspråk på kupongen)
När användaren är <i>inte</i> inskrivna i alla kurser (kontrollerade) eller om vi skapar/uppdaterar alla inskrivningar.';
$string['landscape'] = 'Landskap';
$string['languageoptions'] = 'Kraftspråk';
$string['leftmargin'] = 'Vänstermarginal';
$string['leftmargin_help'] = 'Detta är PDF-filens vänstra marginal i mm.';
$string['letters'] = 'Små bokstäver';
$string['load'] = 'Ladda';
$string['load_mailtemplate'] = 'E-postmall';
$string['load_mailtemplate_help'] = 'Välj en e- postmall. Akta dig: det här uppdaterar sidan för att ladda innehållet i e- postmallen';
$string['loadtemplate'] = 'Ladda mall';
$string['loadtemplatemsg'] = 'Är du säker på att du vill ladda mallen? Det tar bort alla befintliga sidor och element för certifikatet.';
$string['logo:default'] = 'Förvald logotyp';
$string['logo:none'] = 'Använd inte en logotyp';
$string['logomanager:desc'] = 'Hantera logotyper som kan användas på kupongerna i PDF-format.<br/>
Tänk på storleken på de bilder du laddar upp.<br/>
Du <i>bör</i> bara använda A4-bilder med 300 dpi (2480 × 3508 pixlar).<br/>
<i>Alla</i> andra bildstorlekar kan ge oväntade resultat.
';
$string['mailtemplates'] = 'Hantera e-postmallar';
$string['mailtemplates:title'] = 'Hantera e-postmallar';
$string['managetemplates'] = 'Hantera mallar';
$string['managetemplatesdesc'] = 'Den här länken tar dig till en ny skärm där du kommer att kunna hantera mallar som används av mallaktiviteter i kurser.';
$string['massaction'] = 'Välj massaktion';
$string['messageprovider:coupon_notification'] = 'Kuponger genererade anmälan';
$string['messageprovider:coupon_task_notification'] = 'Personliga kuponger skickas ut anmälan';
$string['missing_config_info'] = 'Lägg din extra information här - att ställas in i den globala konfigurationen av blocket.';
$string['modify'] = 'Redigera';
$string['name'] = 'Namn';
$string['nametoolong'] = 'Du har överskridit den maximala tillåtna längden för namnet';
$string['noimage'] = 'Ingen bild';
$string['notemplates'] = 'Inga mallar';
$string['notify:already_enrolled_in_course_list'] = 'Du är redan inskriven i kurs(er): {$a}';
$string['notify:already_enrolled_in_course_list_all_suspended'] = 'Du är redan inskriven i: {$a->suspendedcourses} Alla dessa inskrivningar är avstängda.';
$string['notify:already_enrolled_in_course_list_with_suspended'] = 'Du är redan aktivt registrerad i: {$a->activecourses}. Du har inaktiva registreringar i: {$a->suspendedcourses}';
$string['notify:already_enrolled_in_courses'] = 'Du är redan registrerad';
$string['notify:now_enrolled_in_courses'] = 'Du är nu inskriven i kurs(er): {$a}';
$string['numbersuffix_nd_as_in_second'] = 'nd';
$string['numbersuffix_rd_as_in_third'] = 'rd';
$string['numbersuffix_st_as_in_first'] = 'st';
$string['numcourses'] = 'Max antal kurser att välja';
$string['numeric'] = 'Tal';
$string['options'] = 'Inställningar';
$string['othersettings'] = 'Andra inställningar';
$string['page'] = 'Sida {$a}';
$string['page:generate_coupon.php:title'] = 'Generera kuponger';
$string['page:generate_coupon_step_five.php:title'] = 'Generera kuponger';
$string['page:generate_coupon_step_four.php:title'] = 'Generera kuponger';
$string['page:generate_coupon_step_three.php:title'] = 'Generera kuponger';
$string['page:generate_coupon_step_two.php:title'] = 'Generera kuponger';
$string['page:unused_coupons.php:title'] = 'Oanvända kuponger';
$string['pdf-meta:keywords'] = 'Moodle Kupong';
$string['pdf-meta:subject'] = 'Moodle Kupong';
$string['pdf-meta:title'] = 'Moodle Kupong';
$string['pdf:titlename'] = 'Moodle Kupong';
$string['pdf_generated'] = 'Kupongerna har bifogats detta e-postmeddelande i PDF-filer.<br /><br />';
$string['pdfmerge'] = 'PDF-utgång';
$string['pdfsettings'] = 'PDF-inställningar';
$string['pluginname'] = 'Kupong';
$string['portrait'] = 'Porträtt';
$string['posx'] = 'Position X';
$string['posx_help'] = 'Detta är positionen i mm från det övre vänstra hörnet som du vill att elementets referenspunkt ska lokalisera i x-riktningen.';
$string['posy'] = 'Position Y';
$string['posy_help'] = 'Det här är positionen i mm från det övre vänstra hörnet som du vill att elementets referenspunkt ska lokalisera i y-riktningen.';
$string['preview-pdf'] = 'Förhandsgranska PDF';
$string['print'] = 'Skriv ut';
$string['privacy:metadata:block_coupon'] = 'Kupongblocket lagrar kupong / kupongkoder och länkar användare som har hävdat det';
$string['privacy:metadata:block_coupon:claimed'] = 'Anger om kupongen löstes in';
$string['privacy:metadata:block_coupon:email_body'] = 'Innehållet i e-postmeddelandet som en (personlig) kupong skickas, om alls';
$string['privacy:metadata:block_coupon:for_user_email'] = 'E-postadress till den person som en (personlig) kupong skickas till, om det alls';
$string['privacy:metadata:block_coupon:for_user_gender'] = 'Kön på den person som en (personlig) kupong skickas till, om alls';
$string['privacy:metadata:block_coupon:for_user_name'] = 'Namn på den person till vilken en (personlig) kupong skickas, om den alls';
$string['privacy:metadata:block_coupon:roleid'] = 'Roll-ID som ska tilldelas / för den tilldelade kupongen';
$string['privacy:metadata:block_coupon:submission_code'] = 'Kupong prenumerationskod';
$string['privacy:metadata:block_coupon:timecreated'] = 'Den tid då registret upprättas';
$string['privacy:metadata:block_coupon:timeexpired'] = 'Utgångsdatum för kupongen';
$string['privacy:metadata:block_coupon:timemodified'] = 'Tidpunkt då posten ändras';
$string['privacy:metadata:block_coupon:userid'] = 'Den primära databasnyckeln för Moodle- användaren';
$string['privacy:metadata:block_coupon_requests:clientref'] = 'Kundreferens';
$string['privacy:metadata:block_coupon_requests:configuration'] = 'Specifik konfiguration';
$string['privacy:metadata:block_coupon_requests:denied'] = 'Om begäran avslås eller inte';
$string['privacy:metadata:block_coupon_requests:finalized'] = 'Huruvida begäran har slutförts eller inte';
$string['procid'] = 'Process-ID';
$string['promo'] = 'Kuponginsticksprogram för Moodle';
$string['promodesc'] = 'Detta plugin är skrivet av Sebsoft Managed Hosting & Software Development
(<a href=\'http://www.sebsoft.nl/\' target=\'_new\'>http://sebsoft.nl</a>).<br /><br />
{$a}<br /><br />';
$string['rearrangeelements'] = 'Ompositioneringselement';
$string['rearrangeelementsheading'] = 'Dra och släpp element för att ändra var de är placerade på certifikatet.';
$string['recipient:gender'] = 'Kön';
$string['recipient:name'] = 'Mottagarens namn';
$string['recipient:none'] = 'Inga';
$string['recipient:selected:users'] = 'Utvalda användare';
$string['recipients'] = 'Mottagare';
$string['refpoint'] = 'Plats för referenspunkt';
$string['refpoint_help'] = 'Referenspunkten är platsen för ett element från vilket dess x- och y-koordinater bestäms. Den indikeras av \'+\' som visas i mitten eller hörnen av elementet.';
$string['remove-count'] = 'Detta kommer att avlägsna <i>{$a}</i> kupong(er)';
$string['removecourse'] = 'Ta bort kurs \'{$a}\' från alternativ';
$string['replacecohorts'] = 'Ersätt kohort(er)';
$string['replacecohorts:err:nocoupons'] = 'Inga oanmälda kohorttypkuponger finns';
$string['replacecourses'] = 'Ersätt kurs(er)';
$string['replacecourses:err:nocoupons'] = 'Inga outtagna kuponger för kurstyp finns';
$string['replacetemplate'] = 'Ersätt';
$string['report:cohorts'] = 'Kohort';
$string['report:coupon_code'] = 'Prenumerationskod';
$string['report:dateformat'] = '%d-%m-%Y %H:%M:%S';
$string['report:dateformatymd'] = '%d-%m-%Y';
$string['report:download-excel'] = 'Ladda ner oanvända kuponger';
$string['report:enrolperiod'] = 'Anmälningsperiod';
$string['report:for_user_email'] = 'Planerat för';
$string['report:for_user_name'] = 'Mottagarens namn';
$string['report:heading:action'] = 'Åtgärd(er)';
$string['report:heading:cohortname'] = 'Kohort( er)';
$string['report:heading:coupon'] = 'Kupong';
$string['report:heading:couponcode'] = 'Använd kod';
$string['report:heading:coursename'] = 'Bannamn';
$string['report:heading:coursetype'] = 'Kurstyp';
$string['report:heading:datecomplete'] = 'Datum avslutat';
$string['report:heading:datestart'] = 'Startdatum';
$string['report:heading:errormessage'] = 'Fel';
$string['report:heading:errortype'] = 'Typ';
$string['report:heading:grade'] = 'Betyg';
$string['report:heading:iserror'] = 'Är fel?';
$string['report:heading:status'] = 'Status';
$string['report:heading:timecreated'] = 'Datum';
$string['report:heading:type'] = 'Typ';
$string['report:heading:user'] = 'Användare';
$string['report:immediately'] = 'Omedelbart';
$string['report:issend'] = 'Skickas';
$string['report:owner'] = 'Ägare';
$string['report:senddate'] = 'Skicka datum';
$string['report:status_completed'] = 'Kursen avslutad';
$string['report:status_not_started'] = 'Kursen har inte börjat än';
$string['report:status_started'] = 'Kursen har börjat';
$string['report:timeexpired'] = 'Upphör att gälla';
$string['request:accept:content'] = '<p>Kära {$a->fullname}</p>,
<p>Du får detta meddelande eftersom dina begärda kuponger har genererats.<br/>
Kupongerna finns tillgängliga för nedladdning på e-learning-miljön.<br /><br />
Klicka på {$a->downloadlink} för att få dina kuponger</p>{$a->custommessage}
<p>Med vänlig hälsning,<br /><br />
{$a->signoff}</p>';
$string['request:accept:custommessage'] = '<p>Följande kommentar har lagts till för dig: {$a}</p>';
$string['request:accept:heading'] = 'Acceptera denna kupongbegäran';
$string['request:accept:subject'] = 'Kupongförfrågan accepterad.';
$string['request:adduser:heading'] = 'Lägga till en användare som kan göra kupongförfrågningar';
$string['request:adduser:info'] = 'Välj en användare som kommer att tillåtas att göra kupongförfrågningar nedan.<br/>
Du kan börja skriva i väljaren nedan för att begränsa din användarsökning.<br/>
När du valt användaren, klicka på nästa och du kommer att omdirigeras för att ytterligare konfigurera inställningarna för den här användaren.
';
$string['request:coupons'] = 'Begär kuponger';
$string['request:deny:heading'] = 'Neka denna kupongbegäran';
$string['request:deny:subject'] = 'Kupongbegäran nekad.';
$string['request:info'] = 'Begäran om {$a->amount} kuponger';
$string['request:message'] = 'Användarmeddelande';
$string['request:sendmessage'] = 'Informera användaren?';
$string['requestusersettings'] = 'Begär användarinställningar';
$string['requestusersettings_desc'] = 'Det här avsnittet har alternativ för att begränsa gränssnitt för kupongbegäran.<br/>
Dessa inställningar har införts specifikt för att begränsa vad förfrågan användare kan se.<br/>
För GDPR-överensstämmelse kanske du vill inaktivera några av dessa alternativ.';
$string['required:atleastonecohortorcourse'] = 'Välj minst en kurs eller en kohort.';
$string['requiredtimenotmet'] = 'Du måste spendera minst {$a->requiredtime} minuter i kursen innan du kan komma åt detta certifikat.';
$string['revert:confirm'] = 'Jag förstår och vill ändra på förändringarna.';
$string['revert:mod'] = 'Det här är en enda postretur för post med ID {$a}.';
$string['revert:numfailed'] = '{$a} reversioner kunde inte göras (data återspeglar inte längre korrekt / nuvarande tillstånd eller kupong hävdades).';
$string['revert:numsuccess'] = '{$a} kuponger har återlämnats.';
$string['revert:proc'] = 'Detta är en batch-återversion för poster med process-ID {$a}.';
$string['revertcohortmod'] = 'Återställ kohortmodifiering(ar).';
$string['revertcohortmod:descriptor'] = '<div class="alert alert-info">Du är på väg att återställa kohortändringarna till {$a->numitems} kuponger.<br/>
{$a->extinfo}<br/>
Reversion kommer att innebära att vi kommer att ångra åtgärden där kohort {$a->fromname} ({$a->fromidnumber}) uppdaterades till {$a->toname} ({$a->toidnumber}).<br/><br/>
Observera att relevanta ändringsposter kommer att tas bort som en del av processen.
</div>';
$string['revertcoursemod'] = 'Ångra kursändringarna.';
$string['revertcoursemod:descriptor'] = '<div class="alert alert-info">Du är på väg att återställa kursändringarna till {$a->numitems} kuponger.<br/>
{$a->extinfo}<br/>
Omvändning innebär att vi ångrar åtgärden där kurs {$a->fromname} ({$a->fromidnumber}) uppdaterades till {$a->toname} ({$a->toidnumber}).<br/><br/>
Observera att relevanta ändringsposter kommer att tas bort som en del av processen.
</div>';
$string['revertmod'] = 'Återställ ändring av objekt.';
$string['revertproc'] = 'Återställ modifieringen.';
$string['rightmargin'] = 'Högermarginal';
$string['rightmargin_help'] = 'Detta är den högra marginalen för PDF-filen i mm.';
$string['save'] = 'Spara';
$string['saveandclose'] = 'Spara och stäng';
$string['saveandcontinue'] = 'Spara och fortsätt';
$string['savechangespreview'] = 'Spara ändringar och förhandsgranska';
$string['savetemplate'] = 'Spara mall';
$string['searchcohorts:desc'] = 'Kohorter kommer att sökas i följande fält:<ul><li>Namn</li><li>ID-nummer</li><li>Beskrivning</li></ul>';
$string['searchcourses:desc'] = 'Kurser kommer att sökas i följande fält:<ul><li>Kortnamn</li><li>Fullständigt namn</li><li>ID-nummer</li></ul>';
$string['select:logo'] = 'Välj malllogotyp';
$string['select:logo:desc'] = 'Välj en malllogotyp.<br/>Detta kommer endast att användas när en PDF kommer att genereras för kuponger.';
$string['select:logo_help'] = 'Välj en malllogotyp.<br/>Detta kommer endast att användas när en PDF kommer att genereras för kuponger.';
$string['separatepdfs'] = 'Skapa separata PDF-filer';
$string['setprotection'] = 'Ställ in skydd';
$string['setprotection_help'] = 'Välj de åtgärder du vill förhindra att användare utför på det här certifikatet.';
$string['showform-amount'] = 'Jag vill skapa en godtycklig mängd kuponger';
$string['showform-csv'] = 'Jag vill skapa kuponger med en CSV med mottagare';
$string['showform-manual'] = 'Jag vill manuellt konfigurera mottagarna';
$string['showposxy'] = 'Visa position X och Y';
$string['showposxy_desc'] = 'Detta visar X- och Y-positionen när ett element redigeras, vilket gör det möjligt för användaren att exakt ange platsen.

Detta krävs inte om du planerar att enbart använda dra och släpp-gränssnittet för detta ändamål.';
$string['signup:login'] = 'Jag har redan ett konto och vill logga in';
$string['signup:success'] = 'Du har registrerat dig och kommer nu att omdirigeras till inloggningssidan.<br/>
Vänligen validera att du faktiskt har fått tillgång till kursen efter att du loggat in.';
$string['sourcecohort'] = 'Från kohort';
$string['sourcecourse'] = 'Från kurs';
$string['sourceitem'] = 'Från item';
$string['str:coursegroupings:add'] = 'Lägg till kursgruppering';
$string['str:inputhelp'] = 'Ange kupongkoden du har fått i fältet nedan för att få tillgång till kurserna.';
$string['str:mandatory'] = 'Obligatoriskt';
$string['str:optional'] = 'Valfritt';
$string['str:request:add'] = 'Begär kuponger';
$string['str:request:adduser'] = 'Lägg till användare';
$string['str:request:cohortcoupons'] = 'Begär kohortkuponger';
$string['str:request:coursecoupons'] = 'Begär kurskuponger';
$string['str:request:details'] = 'Min begäran detaljer';
$string['str:signuphelp'] = 'Använd länken nedan för att skapa ett nytt konto <i>med</i> en kupongkod om du har fått en men har inget aktivt konto ännu';
$string['success:coupon_used'] = 'Kupongen är inlöst. Du har nu tillgång till kurserna.';
$string['success:template:delete'] = 'Mall borttagen';
$string['success:template:duplicate'] = 'Mall duplicerad';
$string['success:uploadimage'] = 'Din nya kupongbild har laddats upp.';
$string['systemimage'] = 'Webbplatsens bild: {$a}';
$string['tab:apidocs'] = 'API-dokumentation';
$string['tab:cleaner'] = 'Rengöring';
$string['tab:cpmycoupons'] = 'Mina kuponger';
$string['tab:downloadbatchlist'] = 'Satsarkiv';
$string['tab:errors'] = 'Felrapporter';
$string['tab:listrequests'] = 'Mina önskemål';
$string['tab:maillog'] = 'E-postlogg';
$string['tab:personalcoupons'] = 'Personliga kuponger';
$string['tab:report'] = 'Lägesrapport';
$string['tab:requests'] = 'Kupongförfrågan';
$string['tab:requestusers'] = 'Kupongförfrågan användare';
$string['tab:unused'] = 'Oanvända kuponger';
$string['tab:used'] = 'Använda kuponger';
$string['tab:wzcoupongroupings'] = 'Hantera kursgrupperingar';
$string['tab:wzcouponimage'] = 'Mallbild';
$string['tab:wzcoupons'] = 'Generera kupong(er)';
$string['targetcohort'] = 'Till kohort';
$string['targetcourse'] = 'Till kursen';
$string['targetitem'] = 'Till objekt';
$string['task:cleanup'] = 'Städa upp oanvända gamla kuponger';
$string['task:sendcoupons'] = 'Skicka schemalagda kuponger';
$string['task:unenrolcohorts'] = 'Ta bort utgångna kupongregistreringar från kohorter';
$string['tasksettings'] = 'Uppgiftsinställningar';
$string['tasksettings_desc'] = '';
$string['template'] = 'Mall';
$string['templatename'] = 'Mallnamn';
$string['templatenameexists'] = 'Det mallnamnet används för närvarande, välj ett annat.';
$string['templates'] = 'Mallar';
$string['templatesettings'] = 'Mallinställningar';
$string['text'] = 'Text';
$string['text_help'] = 'Detta är den text som kommer att visas i PDF-filen.';
$string['textsettings'] = 'Textinställningar';
$string['textsettings_desc'] = 'Här kan du konfigurera anpassade texter som ska visas av olika guiden skärmar för kupongen generator';
$string['th:action'] = 'Åtgärd(er)';
$string['th:batchid'] = 'Batch';
$string['th:handedoutto'] = 'Utlämnad till';
$string['edithandoutlastchanged'] = 'Redigera mottagare — Senast ändrad: {$a}';
$string['th:handedouttolastmodified'] = 'Mottagare senast ändrad';
$string['privacy:metadata:block_coupon:handedoutto'] = 'Den mottagare som kupongens ägare har angett vid utlämningen.';
$string['th:claimedon'] = 'Inlöst den';
$string['th:cohorts'] = 'Kohort';
$string['th:course'] = 'Kurs';
$string['th:enrolperiod'] = 'Registreringsperiod';
$string['th:for_user_email'] = 'Planerat för';
$string['th:fullname'] = 'Fullnamn';
$string['th:groups'] = 'Grupp(er)';
$string['th:immediately'] = 'Omedelbart';
$string['th:issend'] = 'Skickat?';
$string['th:owner'] = 'Ägare';
$string['th:roleid'] = 'Roll';
$string['th:senddate'] = 'Skicka datum';
$string['th:submission_code'] = 'Prenumerationskod';
$string['th:tid'] = 'Tid ID';
$string['th:timecreated'] = 'Skapad på';
$string['th:usedby'] = 'Påstås av';
$string['timeafter'] = 'Skapad efter';
$string['timebefore'] = 'Skapad före';
$string['topcenter'] = 'Centrera';
$string['topleft'] = 'Överst till vänster';
$string['topright'] = 'Överst till höger';
$string['type'] = 'Typ';
$string['unlimited_access'] = 'obegränsad';
$string['uploadimage'] = 'Ladda upp bild';
$string['uploadimagedesc'] = 'Den här länken tar dig till en ny skärm där du kommer att kunna ladda upp bilder.
Denna metod kommer att vara tillgänglig på hela webbplatsen för alla användare som kan skapa ett certifikat.';
$string['url:api_docs'] = 'API Dokumentation';
$string['url:couponsignup'] = 'Registrera dig med en kupongkod';
$string['url:generate_coupons'] = 'Generera kupong';
$string['url:input_coupon'] = 'Input Kupong';
$string['url:managelogos'] = 'Hantera kupongbilder';
$string['url:uploadimage'] = 'Ändra kupongbild';
$string['url:view_reports'] = 'Visa rapporter';
$string['url:view_unused_coupons'] = 'Visa oanvända kuponger';
$string['userconfig:allowselectenrolperiod'] = 'Tillåt val av inskrivningsperiod';
$string['userconfig:allowselectlogo'] = 'Tillåt val av kuponglogotyp';
$string['userconfig:allowselectqr'] = 'Tillåt val av QR-kod';
$string['userconfig:allowselectrole'] = 'Tillåt val av roll';
$string['userconfig:allowselectseperatepdf'] = 'Tillåt val av förmåga att generera separata PDF-filer';
$string['userconfig:default'] = 'Standardinställning';
$string['userconfig:renderqrcode:default'] = 'Aktivera inkludering av QR-kod som standard';
$string['userconfig:seperatepdf:default'] = 'Aktivera generera separata PDF-filer som standard';
$string['userdateformat'] = 'Användardatumformat';
$string['userlanguage'] = 'Använd användarinställningar';
$string['userlanguage_help'] = 'Du kan tvinga språket i mallen att åsidosätta användarens språkinställningar.';
$string['usetype'] = 'PDF-metod';
$string['view:api:heading'] = 'Kupong API';
$string['view:api:title'] = 'Kupong API';
$string['view:api_docs:heading'] = 'Dokumentation för kupong-API:t';
$string['view:api_docs:title'] = 'Dokumentation för kupong-API:t';
$string['view:cleanup:heading'] = 'Rengör kuponger';
$string['view:cleanup:title'] = 'Rengör kuponger';
$string['view:coursegroupings:admin:heading'] = 'Hantera kursgrupperingar';
$string['view:coursegroupings:admin:title'] = 'Kursgrupperingar';
$string['view:download:heading'] = 'Ladda ner dina kuponger';
$string['view:download:title'] = 'Ladda ner kuponger';
$string['view:downloadbatches:title'] = 'Nedladdningsbara batcharkiv';
$string['view:errorreport:heading'] = 'Rapportera - Kupongfel';
$string['view:errorreport:title'] = 'Rapportera - Kupongfel';
$string['view:extendenrolment:heading'] = 'Kupong: inskrivningsförlängningar';
$string['view:extendenrolment:title'] = 'Kupong: inskrivningsförlängningar';
$string['view:extendenrolment_step1:heading'] = 'Förläng inskrivningar: välj kurs(er)';
$string['view:extendenrolment_step1:title'] = 'Förläng inskrivningar: välj kurs(er)';
$string['view:extendenrolment_step2:heading'] = 'Utöka inskrivningar: välj användare';
$string['view:extendenrolment_step2:title'] = 'Utöka inskrivningar: välj användare';
$string['view:extendenrolment_step3:heading'] = 'Förläng inskrivningar: bekräfta';
$string['view:extendenrolment_step3:title'] = 'Förläng inskrivningar: bekräfta';
$string['view:generate_coupon:heading'] = 'Generera kupong';
$string['view:generate_coupon:title'] = 'Generera kupong';
$string['view:generator:cohort:heading'] = 'Generera kohort kupong(er)';
$string['view:generator:cohort:title'] = 'Generera kohort kupong(er)';
$string['view:generator:course:heading'] = 'Generera kurskuponger';
$string['view:generator:course:title'] = 'Generera kurskuponger';
$string['view:generator:coursegroupings:heading'] = 'Skapa kuponger för kursgruppering(ar)';
$string['view:generator:coursegroupings:title'] = 'coursegrouping kupong generator';
$string['view:index.php:title'] = 'Kuponggenerator';
$string['view:input_coupon:heading'] = 'Ange kupongkod';
$string['view:input_coupon:title'] = 'Ange kupongkod';
$string['view:mailtemplates'] = 'E-postmallar';
$string['view:reports-editlog:heading'] = 'Redigera logg';
$string['view:reports-editlog:title'] = 'Redigera logg';
$string['view:reports-maillog:heading'] = 'E-postlogg';
$string['view:reports-maillog:title'] = 'E-postlogg';
$string['view:reports-personal:heading'] = 'Rapportera - Personliga kuponger';
$string['view:reports-personal:title'] = 'Rapportera - Personliga kuponger';
$string['view:reports-unused:heading'] = 'Rapportera - Oanvända kuponger';
$string['view:reports-unused:title'] = 'Rapportera - Oanvända kuponger';
$string['view:reports-used:heading'] = 'Rapportera - Använda kuponger';
$string['view:reports-used:title'] = 'Rapportera - Använda kuponger';
$string['view:reports:heading'] = 'Rapport – kupongbaserade framsteg';
$string['view:reports:title'] = 'Rapport – kupongbaserade framsteg';
$string['view:request:heading'] = 'Begär kuponger';
$string['view:request:title'] = 'Begär kuponger';
$string['view:requests:admin:heading'] = 'Administration av kupongförfrågan';
$string['view:requests:admin:title'] = 'Administration av kupongförfrågan';
$string['view:selectcourses:heading'] = 'Välj kurs(er) att anmäla dig till';
$string['view:selectcourses:title'] = 'Välj kurs(er)';
$string['view:uploadimage:heading'] = 'Ladda upp en ny kupongbakgrund';
$string['view:uploadimage:title'] = 'Ladda upp kupongbakgrund';
$string['view:userrequest:heading'] = 'Mina kupongförfrågningar';
$string['view:userrequest:title'] = 'Mina kupongförfrågningar';
$string['width'] = 'Bredd';
$string['width_help'] = 'PDF-sidans bredd i mm. Ett A4-ark är 210 mm brett, medan Letter-formatet är 216 mm brett.';
$string['with-names'] = 'Med följande namn eller identifierare';
$string['withselectedcoupons'] = 'Med utvalda kuponger';
