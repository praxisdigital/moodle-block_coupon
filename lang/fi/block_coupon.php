<?php
// SPDX-License-Identifier: GPL-3.0-or-later

$string['action:coupon:delete'] = 'Poista kuponki';
$string['action:coupon:delete:confirm'] = 'Haluatko varmasti poistaa tämän kupongin? Tätä ei voi perua!';
$string['action:coursegrouping:delete'] = 'Poista ryhmittely';
$string['action:coursegrouping:details'] = 'Näytä ryhmittelyn yksityiskohdat';
$string['action:coursegrouping:edit'] = 'Muokkaa ryhmittelyä';
$string['action:error:delete'] = 'Poista virhe';
$string['addcohortstoexisting'] = 'Lisää kohortteja kuponkiin? Jos ei ole valittuna, vanhat kohortit ovat ensin linkittämättömiä.';
$string['addcoursestoexisting'] = 'Lisää kursseja kuponkiin? Jos ei ole valittuna, vanhat kurssit ovat ensin linkittämättömiä.';
$string['addelement'] = 'Lisää elementti';
$string['addpage'] = 'Lisää sivu';
$string['affecteditems'] = 'Muuttuneiden kohteiden määrä';
$string['aligncenter'] = 'Keskitetty';
$string['alignleft'] = 'Vasen kohdistus';
$string['alignment'] = 'Tasaus';
$string['alignment_help'] = 'Tämä ominaisuus asettaa elementin vaakasuuntaisen linjauksen. Jotkin elementit eivät välttämättä tue tätä, kun taas toisten käyttäytyminen voi vaihdella.';
$string['alignright'] = 'Oikea kohdistus';
$string['alphachannel'] = 'Alfa-kanava';
$string['alphachannel_help'] = 'Tämä arvo määrittää, kuinka läpinäkyvä kuva on. Voit asettaa alfa-kanavan 0:sta (täysin läpinäkyvä) 1:een (täysin läpinäkymätön).';
$string['and'] = 'sekä';
$string['batchidselect'] = 'Erätunniste';
$string['mybatchidselect'] = 'Oman erän tunniste';
$string['blockname'] = 'Kuponki';
$string['button:continue'] = 'Jatka';
$string['button:next'] = 'Seuraava';
$string['button:save'] = 'Luo kuponkeja';
$string['button:submit_coupon_code'] = 'Lunasta kuponki';
$string['capitals'] = 'Suuraakkoset/suuraakkoset';
$string['choose:courses:explain'] = 'Valitse kurssi(t), johon haluat ilmoittautua alla.<br/>
Tällä kupongilla voit valita {$a->maxamount} kurssi(a).';
$string['claimee'] = 'Kupongin lunastaja';
$string['claimworkflow1_help'] = '1: alkuperäinen työnkulku: kuponkeja haetaan tai hylätään aina. Jos vaatimus, kuponkikoodi ei ole käytettävissä.';
$string['claimworkflow2_help'] = '2: laajennettu työnkulku: kuponkeja vaaditaan joskus. Jos käyttäjä yrittää vaatia kurssikuponkia yhdellä tai useammalla kurssilla, ja käyttäjä on jo kirjoilla kaikilla linkitetyillä kursseilla,
saatavaa ei täytetä ja kuponkikoodi säilyy käyttökelpoisena.';
$string['claimworkflow:1'] = 'Vakio (alkuperäinen)';
$string['claimworkflow:2'] = 'Laajennettu (kuponkikoodit voivat vapautua uudelleen)';
$string['cleanup:confirm:confirmmessage'] = 'Kyllä, haluan poistaa kupongit näillä vaihtoehdoilla';
$string['cleanup:confirm:header'] = 'Vahvista seuraavat puhdistusvaihtoehdot';
$string['clientref'] = 'Asiakkaan viite';
$string['request:batchname'] = 'Erän nimi';
$string['request:batchname:invalid'] = 'Erän nimi ei saa sisältää vinoviivoja (/), kenoviivoja (\\) eikä ohjausmerkkejä.';
$string['request:batchname:toolong'] = 'Erän nimessä saa olla enintään {$a} merkkiä.';
$string['request:batchname:plaintext'] = 'Anna erän nimi pelkkänä tekstinä.';
$string['request:accept:batchname'] = 'Pyyntö hyväksytty. Lopullinen erätunniste: {$a}';
$string['request:accept:deliveryfailed'] = 'Erän {$a} kuponkeja ei voitu lähettää sähköpostitse. Voit yrittää uudelleen kohdassa Epäonnistuneet toimitukset.';
$string['request:delivery:busy'] = 'Pyyntöä käsitellään jo. Yritä uudelleen, kun sivu on päivittynyt.';
$string['request:delivery:failedlist'] = 'Epäonnistuneet toimitukset';
$string['request:delivery:notpending'] = 'Tähän pyyntöön liittyvää toimitusta ei voi yrittää uudelleen.';
$string['request:delivery:resend'] = 'Lähetä kupongit uudelleen';
$string['request:delivery:resent'] = 'Kupongit lähetetty. Lopullinen erätunniste: {$a}';
$string['request:delivery:unavailable'] = 'Kuponkeja ei voi lähettää uudelleen, koska alkuperäinen erä tai vastaanottaja ei ole enää saatavilla.';
$string['privacy:metadata:block_coupon_requests:deliverydata'] = 'Alkuperäisten kuponkien tunnisteet ja hyväksymisviesti, jotka säilytetään, kunnes toimitus onnistuu';
$string['privacy:metadata:block_coupon_requests:batchname'] = 'Pyynnön tekijän antama erän nimi';
$string['privacy:metadata:block_coupon:batchid'] = 'Kupongin lopullinen erätunniste';
$string['th:displaybatchname'] = 'Erän nimi';
$string['close'] = 'Sulje';
$string['cohort'] = 'kohortti';
$string['cohortcouponsettings'] = 'Kohorttikuponkien asetukset';
$string['cohortcouponsettings_help'] = 'Tämä osio on tarkoitettu erityisesti kohorttikuponkiin liittyville asetuksille';
$string['combinedpdf'] = 'Luo yksi PDF';
$string['confirm:cohortinfo'] = 'Kohortin tiedot';
$string['confirm:coursegroupinginfo'] = 'Kurssin ryhmittelyinfo';
$string['confirm:courseinfo'] = 'Kurssitiedot';
$string['confirm_coupons_sent_body'] = '
Hei,<br /><br />

Kaikki {$a->timecreated} luomasi kupongit on lähetetty.<br /><br />

Ystävällisin terveisin<br /><br />

Moodlen ylläpitäjä';
$string['confirm_coupons_sent_subject'] = 'Kaikki kupongit on lähetetty';
$string['copy'] = 'Kopioi';
$string['coupon:addinstance'] = 'Lisää uusi Kuponkilohko';
$string['coupon:administration'] = 'Hallinnoi Kuponki-lohkoa';
$string['coupon:claim:wronguser'] = 'Tätä henkilökohtaista kuponkia <i>ei</i> ole tarkoitettu sinulle.';
$string['coupon:cleanup:heading'] = 'Puhtaat kupongit';
$string['coupon:cleanup:info'] = 'Valitse tällä lomakkeella järjestelmästä poistettavat kupongit.<br/>
<b>Varoitus:</b> Toiminto <i>poistaa</i> kupongit järjestelmästä. Poistettuja kuponkeja ei voi palauttaa.';
$string['coupon:coursegrouping:heading'] = 'Määritä kurssien ryhmittely';
$string['coupon:deleted'] = 'Kuponki on poistettu';
$string['coupon:expirationmethod'] = 'Vanhenemismenetelmä';
$string['coupon:expirationmethod_help'] = 'Vanhentumismenetelmä kertoo, miten syntyneitä kuponkeja voi käyttää.<br/>
Seuraavat vaihtoehdot ovat käytettävissä:<ul>
<li>Ei mitään: kupongit eivät vanhene</li>
<li>Päivämäärä: Aseta viimeinen käyttöpäivä</li>
<li>Kesto: kupongit vanhenevat ilmoitetun ajan kuluttua (luomispäivään suhteutettuna)</li>
</ul>
Huomaa, että vanhentuneet kupongit poistetaan automaattisesti, kun käyttöpäivä on kulunut.
Mitään historiaa tai arkistointia ei tehdä (toisin sanoen: täydellinen poisto ilman mahdollisuutta saada poistetut merkinnät palautettua).
';
$string['coupon:expiresat'] = 'Kupongit vanhentuvat';
$string['coupon:expiresin'] = 'Kupongit vanhenevat sen jälkeen, kun';
$string['coupon:extendenrol'] = 'Ilmoittautumisajan pidentämiskuponkeja';
$string['coupon:extendenrolments'] = 'Luo kuponkeja kurssien ilmoittautumisten jatkamiseksi';
$string['coupon:extenrol:summary'] = 'Kupongin tyyppi: {$a->coupontype}<br/>
Syntyvien kuponkien määrä: {$a->amount}<br/>
Taustaa käytetään tuottamaan kuponki(a): {$a->logo}<br/>
Kuponkeja syntyy: {$a->owner}<br/>
Valitut kurssit: {$a->courses}<br/>
Jatkoaika: {$a->duration}<br/>
Lähetä kuponkeja: {$a->senddate}<br/>
Lähetä kuponkeja: {$a->recipient}<br/><br/>
Sähköposti: {$a->emailbody}<br/>
';
$string['coupon:generatecoupons'] = 'Luo uusi kuponki';
$string['coupon:generator:processing'] = 'Luodaan kuponkeja. Ole hyvä ja odota, tämä sivu päivittyy automaattisesti.';
$string['coupon:inputcoupons'] = 'Käytä kuponkia tilataksesi';
$string['coupon:myaddinstance'] = 'Lisää uusi Kuponki-lohko My Moodle -sivulle';
$string['coupon:send:fail'] = 'Sähköpostin lähettäminen epäonnistui! Reason: {$a}';
$string['coupon:senddate:instant'] = 'Välitön';
$string['coupon:timeframe'] = 'Tyyppi';
$string['coupon:type'] = 'Tyyppi';
$string['coupon:type:all'] = 'Kaikki';
$string['coupon:type:cohort'] = 'Kohorttiin lisääminen';
$string['coupon:type:course'] = 'Kurssille ilmoittautuminen';
$string['coupon:type:coursegrouping'] = 'Kurssiryhmittelyyn ilmoittautuminen';
$string['coupon:type:enrolext'] = 'Ilmoittautumisen jatkaminen';
$string['coupon:used'] = 'Poisto';
$string['coupon:used:all'] = 'Kaikki kupongit';
$string['coupon:used:no'] = 'Vain käyttämättömät kupongit';
$string['coupon:used:yes'] = 'Vain käytetyt kupongit';
$string['coupon:user:heading'] = 'Käyttäjäkokoonpano {$a->firstname} {$a->lastname}:lle';
$string['coupon:user:info'] = 'Käytä alla olevaa lomaketta määrittääksesi vaihtoehdot ja käytettävissä olevat kurssit, joita tämä käyttö voi pyytää kuponkeja';
$string['coupon:viewallreports'] = 'Näytä kuponkiraportit (kaikki kupongit)';
$string['coupon:viewreports'] = 'Näytä omien kuponkien raportit';
$string['coupon_mail_content'] = '<p>Hei {$a->fullname},</p>
<p>Saat tämän viestin, koska uusia kuponkeja on luotu.<br/>
Voit ladata kupongit oppimisympäristöstä.<br /><br />
Lataa kupongit napsauttamalla linkkiä {$a->downloadlink}.</p>
<p>Ystävällisin terveisin<br /><br />
{$a->signoff}</p>';
$string['coupon_mail_csv_content'] = '
Hyvä ##to_gender## ##to_name##,<br /><br />

Teidät on äskettäin merkitty koulutukseen ##course_fullnames##.
Kurssin aikana pääset tutustumaan verkko-oppimisympäristöömme: ##site_name##.<br /><br />

Tässä ympäristössä kurssimateriaalien lisäksi sinulla on mahdollisuus verkostoitua muiden opiskelijoiden kanssa.
Kurssi alkaa useilla valmistelutehtävillä, pyydämme ystävällisesti katsomaan niitä
viimeistään 3 (työ)päivää ennen kurssin alkua.
Sekä sinä että opettaja voitte sitten kunnollisesti valmistautua kurssille.<br /><br />

Kaikki kurssimateriaalit ovat käytettävissäsi viimeistään 4 päivää ennen kurssin alkua.
Aina voi käydä niin, että opettaja pyytää lisämateriaalia lisättäväksi myöhemmin, esimerkiksi
fyysisen istunnon jälkeen. Jos näin tapahtuu, sinun on pakko nähdä tämä oppimisympäristössä
Tapaamisten aikana et saa mitään painettua oppimateriaalia, suosittelemme kannettavan tietokoneen ja/tai tabletin ottamista mukaan.<br /><br />

Kuponkikoodi, jonka tarvitset ilmoittautuaksesi on: ##submission_code##<br/><br/>

Tämä kuponki on henkilökohtainen ja ainutlaatuinen, ja antaa pääsyn sopiville kursseille koulutuksellesi.
Lue kupongin ohjeet huolellisesti.<br /><br />

Jos sinulla on kysymyksiä tilin luomisesta tai jos löydät muita ongelmia, voit ottaa yhteyttä tukipalveluun.
Tietoa löytyy oppimisympäristöstä.
Kun kukaan ei ole käytettävissä vastaamaan kysymykseesi, jätä nimesi, sähköpostiosoitteesi ja puhelinnumerosi taakse ja palaamme takaisin sinulle nimellä
mahdollisimman pian.<br /><br />

Toivotamme teille onnea kurssille.<br /><br />

Ystävällisin terveisin,<br /><br />

##site_name##';
$string['coupon_mail_csv_content_cohorts'] = '
Hyvä ##to_gender## ##to_name##,<br /><br />

Sinut on hiljattain ilmoitettu koulutukseemme **LISÄÄ KOULUTUKSEN NIMI TÄHÄN**.
Kurssin aikana pääset tutustumaan verkko-oppimisympäristöömme: ##site_name##.<br /><br />

Tässä ympäristössä kurssimateriaalien lisäksi sinulla on mahdollisuus verkostoitua muiden opiskelijoiden kanssa.
Kurssi alkaa useilla valmistelutehtävillä, pyydämme ystävällisesti katsomaan niitä
viimeistään 3 (työ)päivää ennen kurssin alkua.
Sekä sinä että opettaja voitte sitten kunnollisesti valmistautua kurssille.<br /><br />

Kaikki kurssimateriaalit ovat käytettävissäsi viimeistään 4 päivää ennen kurssin alkua.
Aina voi käydä niin, että opettaja pyytää lisämateriaalia lisättäväksi myöhemmin, esimerkiksi
fyysisen istunnon jälkeen. Jos näin tapahtuu, sinun on pakko nähdä tämä oppimisympäristössä
Tapaamisten aikana et saa mitään painettua oppimateriaalia, suosittelemme kannettavan tietokoneen ja/tai tabletin ottamista mukaan.<br /><br />

Kuponkikoodi, jonka tarvitset ilmoittautuaksesi on: ##submission_code##<br/><br/>

Tämä kuponki on henkilökohtainen ja ainutlaatuinen, ja antaa pääsyn sopiville kursseille koulutuksellesi.
Lue kupongin ohjeet huolellisesti.<br /><br />

Jos sinulla on kysymyksiä tilin luomisesta tai jos löydät muita ongelmia, voit ottaa yhteyttä tukipalveluun.
Tietoa löytyy oppimisympäristöstämme.
Kun kukaan ei ole käytettävissä vastaamaan kysymykseesi, jätä nimesi, sähköpostiosoitteesi ja puhelinnumerosi taakse ja palaamme takaisin sinulle nimellä
mahdollisimman pian.<br /><br />

Toivotamme teille onnea kurssille.<br /><br />

Ystävällisin terveisin,<br /><br />

##site_name##';
$string['coupon_mail_extend_content'] = 'Hyvä ##to_gender## ##to_name##,<br /><br />

Teidät on merkitty koulutukseen ##course_fullnames## ja teille on myönnetty jatkoaika.
Sinulla on jo pääsy verkko-oppimisympäristöömme: ##site_name##.<br /><br />
Jatkoaika on ##extensionperiod##.<br /><br />

Löydät kupongin, jolla voit laajentaa pääsyä liitteenä olevaan kurssiin. Tämä kuponki on henkilökohtainen ja ainutlaatuinen, ja se laajentaa pääsyn sopiville kursseille koulutuksellesi.
Lue kupongin ohjeet huolellisesti.<br /><br />

Jos sinulla on kysyttävää ongelmista, voit ottaa yhteyttä helpdeskiin.
Tietoa löytyy oppimisympäristöstämme.
Kun kukaan ei ole käytettävissä vastaamaan kysymykseesi, jätä nimesi, sähköpostiosoitteesi ja puhelinnumerosi taakse ja palaamme takaisin sinulle nimellä
mahdollisimman pian.<br /><br />

Ystävällisin terveisin,<br /><br />

##site_name##';
$string['coupon_mail_subject'] = 'Moodle-kuponki luotu';
$string['coupon_notification_content'] = '<p>Pyytämäsi kupongit on luotu<br/>
Sinun olisi pitänyt saada sähköposti, joka sisältää linkin ladataksesi syntyneet kupongit.<br/>
Voit myös ladata kuponkeja suoraan klikkaamalla {$a->downloadlink}</p>
';
$string['coupon_notification_subject'] = 'Kuponkeja syntyy!';
$string['coupon_recipients_desc'] = 'Ladatussa CSV-tiedostossa on oltava seuraavat sarakkeet missä tahansa järjestyksessä: E-mail, Gender, Name.<br/>
Jokaiselle tiedostossa mainitulle henkilölle luodaan kuponki ja lähetetään se sähköpostitse.<br/>
Kupongit luodaan taustatehtävässä, joten niitä <i>ei</i> luoda heti.
Kuponkien luominen voi kestää jonkin aikaa, etenkin jos tiedostossa on paljon käyttäjiä.';
$string['coupons:cleaned'] = 'Yhteensä {$a} kuponkia on puhdistettu / poistettu';
$string['coupons:deleted:partial'] = '{$a->n} kupongista {$a->r} ei poistettu, koska ne liitettiin henkilöön.';
$string['coupons:deleted:success'] = 'Kupongit poistettiin onnistuneesti';
$string['coupons_generated'] = '<p>Kuponki(t) on luotu.<br/>
Sinun olisi pitänyt saada sähköposti, joka sisältää linkin ladataksesi syntyneet kupongit.<br/>
Voit myös ladata kuponkeja suoraan klikkaamalla {$a}.</p>';
$string['coupons_generated_codes_only'] = '<p>Kuponkikoodi(t) on luotu.<br/>
Koska olet valinnut vain koodien luonnin, et saa sähköpostia<br/>
Voit käyttää (käyttämättömien) kuponkien yleiskatsausta, jossa on tietty suodatin erätunnuksella, ladataksesi yleiskuvan luoduista koodeista.</p>';
$string['coupons_ready_to_send'] = 'Kuponki (t) on luotu ja lähetetään syötettynä päivänä.<br />
 Saat vahvistuksen sähköpostiisi, kun kaikki kupongit on lähetetty.';
$string['coupons_sent'] = 'Kuponki(t) on luotu. Useiden minuuttien kuluessa saat sähköpostin, jossa on kuponkeja liitteissä.';
$string['course'] = 'kurssi';
$string['coursecouponsettings'] = 'Kurssikuponkiasetukset';
$string['coursecouponsettings_help'] = 'Tämä osio on erityisesti kurssikuponkeihin liittyviä asetuksia varten';
$string['coursegrouping'] = 'Kurssiryhmittely';
$string['coursegrouping-details'] = 'Kurssin ryhmittelyn yksityiskohdat';
$string['courseimage'] = 'Kurssin kuva: {$a}';
$string['coursenaming'] = 'Kurssin nimeäminen';
$string['coursenaming_help'] = 'Tämä asetus ilmaisee, käytämmekö kurssin lyhyt- vai kokonimeä';
$string['crcohorts'] = 'Valittavat kohortit';
$string['crcohorts_help'] = 'Valitse tästä kohortit, joihin käyttäjä voi pyytää kuponkeja.<br/>
Ole tietoinen siitä, mitä tässä on määritetty! Kohorttien asettaminen tarkoittaa, että pyynnön käyttäjä voi pyytää kohorttikuponkeja generoitavaksi.<br/>
';
$string['createtemplate'] = 'Luo mallipohja';
$string['currentdate'] = 'Nykyinen päiväys';
$string['dateformat'] = 'Päivämäärän muoto';
$string['dateformat_help'] = 'Tämä on sen päivämäärän muoto, joka näytetään';
$string['dateitem'] = 'Päiväys';
$string['dateitem_help'] = 'Tämä on päivämäärä, joka on painettu malliin';
$string['days_access'] = '{$a} päivää';
$string['default-coupon-page-template-botleft'] = '<ol>
<li>Rekisteröidy osoitteessa {site_url}</li>
<li>Saat sähköpostitse vahvistuslinkin. Napsauta linkkiä aktivoidaksesi käyttäjätilisi.</li>
<li>Syötä kuponkikoodisi Moodlen kuponkilohkoon.</li>
<li>Mukavia opiskeluhetkiä!</li>
</ol>';
$string['default-coupon-page-template-botright'] = '<ol>
<li>Kirjaudu osoitteessa {site_url}</li>
<li>Syötä kuponkikoodisi Moodlen kuponkilohkoon.</li>
<li>Mukavia opiskeluhetkiä!</li>
</ol>';
$string['default-coupon-page-template-main'] = 'Tällä kupongilla voit aktivoida pääsyn seuraaviin verkko-opiskelumoduuleihin:<br/>
{courses} ({role})<br/><br/>
Pääsy moduuliin on voimassa {accesstime}.<br/><br/>
Aktivoi pääsy seuraavalla kuponkikoodilla:<br/>
{coupon_code}';
$string['delete:coursegrouping:confirmmessage'] = 'Haluan poistaa tämän kurssin ryhmittelyn';
$string['delete:coursegrouping:header'] = 'Vahvista poistaminen coursegrouping';
$string['delete:coursegrouping:successmsg'] = 'Kurssiryhmittely poistettu onnistuneesti';
$string['delete:request:confirmmessage'] = 'Haluan poistaa tämän pyynnön';
$string['delete:request:description'] = 'todo: pitäisi olla renderöity/templaattipohjainen';
$string['delete:request:header'] = 'Poista kuponkipyyntöni';
$string['delete:request:title'] = 'Poista kuponkipyyntöni';
$string['delete:requestuser:confirmmessage'] = 'Kyllä, haluan poistaa tämän käyttäjän';
$string['delete:requestuser:description'] = 'Tämä poistaa mahdollisuuden pyytää kuponkeja käyttäjälle <b>{$a->firstname} {$a->lastname}</b>.<br/>
Prosessi on peruuttamaton, mutta voit aina määrittää tämän käyttäjän uudelleen lisäämällä hänet uudelleen sallittuihin käyttäjiin.';
$string['delete:requestuser:header'] = 'Poista kuponkipyynnön käyttäjä';
$string['delete:requestuser:notfound'] = 'Käyttäjää, jolla on oikeus pyytää kuponkeja, ei löytynyt. Linkki voi olla vanhentunut.';
$string['deletecertpage'] = 'Poista sivu';
$string['deleteconfirm'] = 'Poista vahvistus';
$string['deletecoupons'] = 'Poista kupongit';
$string['deletecouponsconfirm'] = 'Poistat nyt useita kuponkeja. Huomaa, että tätä tuhoisaa toimintoa ei voi perua.<br/>Oletko varma, että haluat jatkaa?';
$string['deleteelement'] = 'Poista elementti';
$string['deleteelementconfirm'] = 'Haluatko varmasti poistaa tämän elementin?';
$string['deleteissuedcertificates'] = 'Poista myönnetyt varmenteet';
$string['deletepageconfirm'] = 'Haluatko varmasti poistaa tämän sivun?';
$string['deletetemplateconfirm'] = 'Haluatko varmasti poistaa tämän mallin?';
$string['description'] = 'Kuvaus';
$string['download-sample-csv'] = 'Lataa näyte CSV-tiedosto';
$string['downloadcoupons:buttontext'] = 'Klikkaa tästä aloittaaksesi latauksen';
$string['downloadcoupons:text'] = '<div>Voit ladata kuponkeja klikkaamalla alla olevaa linkkiä.<br/>
Huomaa, että voit ladata vain tämän arkiston tai PDF:n <i>kerran</i><br/>
Heti kun olet ladannut, liittyvä tiedosto <i>Tahdon</i> poistetaan.<br/>
{$a}
</div>';
$string['duplicate'] = 'Kaksoiskappale';
$string['duplicateconfirm'] = 'Kaksinkertainen vahvistus';
$string['duplicatetemplateconfirm'] = 'Haluatko varmasti kopioida tämän mallin?';
$string['editcohortcoupon:add:desc'] = 'Lisää seuraavat kohortit tähän kuponkiin';
$string['editcohortcoupon:known'] = 'Nykyiset kuponkikohortit';
$string['editcohortcoupon:known:desc'] = 'Poista nykyiset kohortit tästä kupongista, jota ei pidä säilyttää';
$string['editcohorts'] = 'Muokkaa kuponkikohortteja';
$string['editcoursecoupon:add:desc'] = 'Lisää seuraavat kurssit tähän kuponkiin';
$string['editcoursecoupon:known'] = 'Olemassa olevat kuponkikurssit';
$string['editcoursecoupon:known:desc'] = 'Poista olemassa olevat kurssit tästä kupongista, jota ei pitäisi pitää';
$string['editcourses'] = 'Muokkaa kuponkikursseja';
$string['editelement'] = 'Muokkaa elementtiä';
$string['edittemplate'] = 'Muokkaa pohjaa';
$string['element:bgimage'] = 'Taustakuva';
$string['element:border'] = 'Reuna';
$string['element:code'] = 'Kuponkikoodi';
$string['element:cohort'] = 'Kohortin nimi (nimet)';
$string['element:course'] = 'Kurssin nimi(t)';
$string['element:date'] = 'Päivämäärä';
$string['element:image'] = 'Kuva';
$string['element:personname'] = '(Henkilö) nimi';
$string['element:qrcode'] = 'QR-koodi';
$string['element:text'] = 'Teksti';
$string['element:text:templatevars'] = 'Määritä tekstilohko alla. Voit käyttää seuraavia valinnaisia mallinnettuja muuttujia:{$a}';
$string['elementheight'] = 'Korkeus';
$string['elementheight_help'] = 'Määritä elementin korkeus. Jos "0" on sallittu, se lasketaan automaattisesti.';
$string['elementname'] = 'Alkuaineen nimi';
$string['elementname_help'] = 'Tätä nimeä käytetään tunnistamaan tämä elementti varmennetta muokattaessa. Huomaa: tämä ei näy PDF-tiedostossa.';
$string['elementplugins'] = 'Elementtiliitännäiset';
$string['elements'] = 'Elementit';
$string['elements_help'] = 'Tämä on luettelo elementeistä, jotka näytetään varmenteessa.

Huomaa: Elementit renderöidään tässä järjestyksessä. Järjestystä voidaan muuttaa käyttämällä kunkin elementin vieressä olevia nuolia.';
$string['elementwidth'] = 'Leveys';
$string['elementwidth_help'] = 'Määritä elementin leveys. Jos "0" on sallittu, se lasketaan automaattisesti.';
$string['email:templatevars'] = 'Määritä sähköpostisi sisältö alla. Voit käyttää seuraavia valinnaisia mallinnettuja muuttujia:{$a}';
$string['emailbody'] = 'Sähköposti';
$string['enrolperiod:extension'] = 'Vuoden {$a} aikana';
$string['enrolperiod:indefinite'] = '<i>Epämääräinen</i>';
$string['err:batchid'] = 'Erän nimi on jo käytössä. Valitse toinen nimi tai jätä kenttä tyhjäksi.';
$string['err:bulkaction:typ:diff:msg'] = 'Bulk-toimintoa ei voida suorittaa, koska valituilla kupongeilla on eri tyyppejä.<br/>Näin tapahtuu, kun joillakin valituilla kupongeilla on kurssitehtäviä, kun taas joillakin muilla kupongeilla on kohorttitehtäviä.';
$string['err:bulkaction:typ:diff:title'] = 'Bulk-toimintaa ei voi suorittaa';
$string['err:choose:atleastone'] = 'Valitse kurssi';
$string['err:choose:maxamount'] = 'Saat valita vain yhteensä {$a} kurssi(a)';
$string['err:codesize:left'] = 'Koodausvirhe: for {$a->want} Kuponkeja {$a->size} Ominaisuuksia, joita meillä on {$a->left} lähtö- ja saapumisajat jäljellä (nykyiset merkkivaihtoehdot huomioon ottaen)';
$string['err:coupon:editcohorts:nclaimed'] = 'Kuponkikohortteja ei voi muokata: {$a->claimed} kuponkia on jo haettu.';
$string['err:coupon:editcohorts:ntypes'] = 'Ei voi muokata kuponkikohortteja: valintasi sisältää myös seuraavanlaisia kuponkeja: {$a}.';
$string['err:coupon:editcourses:nclaimed'] = 'Kuponkikursseja ei voi muokata: {$a->claimed}-kuponkeja on jo haettu.';
$string['err:coupon:editcourses:ntypes'] = 'Kuponkikursseja ei voi muokata: valintasi sisältää myös seuraavanlaisia kuponkeja: {$a}.';
$string['err:coupon:generic'] = 'Jokin meni pieleen. Ota yhteyttä järjestelmän ylläpitäjään';
$string['err:download-not-exists'] = 'Arkistoa, jonka haluat ladata, ei enää ole olemassa<br/>
Todennäköisesti olet jo ladannut arkiston.<br/>
Jos olet täysin varma, että sinulla on <i>ei</i> ladatut kupongit itse, ota yhteyttä järjestelmän ylläpitäjään.';
$string['err:editcoupon:notcohortcoupon'] = 'Implisiittinen kuponki ei ole kohorttityyppinen kuponki: ei voi jatkaa';
$string['err:editcoupon:notcoursecoupon'] = 'Implisiittinen kuponki ei ole kurssityyppinen kuponki: ei voi jatkaa';
$string['err:expiration:date'] = 'Voimassaolon päättymispäivä on pätemätön (täytyy olla {$a} jälkeen)';
$string['err:flags:nonumericonly'] = 'Numerot vain kuponkikoodeja ei sallita';
$string['err:idnumber-not-unique'] = 'IDNumber on oltava ainutlaatuinen';
$string['err:myrequests:finalized'] = 'Tämä kuponkipyyntö on jo viimeistelty.';
$string['err:not-a-requestuser'] = 'Sinulla ei ole riittäviä oikeuksia tälle sivulle pääsyyn';
$string['err:overflow'] = 'Kyselyysi löytyi yli {$a} tulosta: ole hyvä ja rajaa hakuasi';
$string['err:revert:params'] = 'Annetut parametrit eivät riitä (odotus: procid tai modid)';
$string['err:revertcohortmod:sourcecohortnotexists'] = 'Ei voi palauttaa: alkuperäistä kohorttia ei enää ole';
$string['err:revertcohortmod:targetcohortnotexists'] = 'Ei voi palauttaa: kohdekohorttia ei enää ole';
$string['err:revertcoursemod:sourcecoursenotexists'] = 'Ei voi palauttaa: alkuperäistä kurssia ei enää ole';
$string['err:revertcoursemod:targetcoursenotexists'] = 'Ei voida palauttaa: kohderataa ei enää ole';
$string['err:tab:enablemycouponsforru'] = '"Omat kupongit" ei ole käytössä näytöllä.';
$string['err:tab:enablemyprogressforru'] = 'Ota käyttöön "my progress"';
$string['err:template:delete'] = 'Mallipohjaa ei voitu poistaa';
$string['err:template:duplicate'] = 'Mallipohjaa ei voitu monistaa';
$string['error:already-enrolled-in-cohorts'] = 'Olet jo ilmoittautunut kaikkiin kohortteihin';
$string['error:already-enrolled-in-courses'] = 'Olet jo ilmoittautunut kaikille kursseille';
$string['error:alternative_email_invalid'] = 'Jos olet valinnut \'käytä vaihtoehtoista sähköpostia\', tässä kentässä tulee olla kelvollinen sähköpostiosoite.';
$string['error:alternative_email_required'] = 'Jos olet valinnut "käytä vaihtoehtoista sähköpostia", tämä kenttä on pakollinen.';
$string['error:cohort-not-found'] = 'Kohorttia ei löytynyt';
$string['error:cohort_sync'] = 'Tapahtui virhe yritettäessä synkronoida kohortteja. Ota yhteyttä tukeen.';
$string['error:coupon:generator'] = 'Generaattorissa tapahtui virheitä:<br/>{$a}';
$string['error:coupon_already_used'] = 'Kuponki tällä koodilla on jo käytetty.';
$string['error:coupon_already_used_other'] = 'Tämän koodin sisältävä kuponki on jo jonkun toisen käytössä.';
$string['error:coupon_already_used_self'] = 'Tämän koodin sisältävä kuponki on jo käytössäsi.';
$string['error:coupon_amount-recipients-both-set'] = 'Määritä useita kuponkeja luoda TAI csv luettelo vastaanottajista.';
$string['error:coupon_amount-recipients-both-unset'] = 'Joko tämä kenttä tai kenttä Vastaanottajat on asetettava.';
$string['error:coupon_amount_too_high'] = 'Anna amunut välillä {$a->min} ja {$a->max}.';
$string['error:coupon_reserved'] = 'Tämän koodin sisältävä kuponki on varattu toiselle käyttäjälle.';
$string['error:course-coupons-not-copied'] = 'Tapahtui virhe yritettäessä kopioida kuponkikursseja uuteen coupon_courses-taulukkoon. Ota yhteyttä tukeen.';
$string['error:course-not-found'] = 'Kurssia ei löytynyt.';
$string['error:group-not-found'] = 'Ryhmää ei löytynyt';
$string['error:grouping-not-found'] = 'Ryhmittelyä ei löytynyt';
$string['error:invalid_coupon_code'] = 'Olet syöttänyt virheellisen kuponkikoodin.';
$string['error:invalid_email'] = 'Anna kelvollinen sähköpostiosoite.';
$string['error:missing_cohort'] = 'Tähän kuponkiin liittyviä kohortteja ei enää ole. Ota yhteyttä tukeen.';
$string['error:missing_course'] = 'Tähän kuponkiin liittyvää kurssia ei enää ole. Ota yhteyttä tukeen.';
$string['error:missing_group'] = 'Tähän kuponkiin liittyvää ryhmää (ryhmiä) ei ole enää olemassa. Ota yhteyttä tukeen.';
$string['error:moodledata_not_writable'] = 'Molledata/coupon_logos -kansiotasi ei voi kirjoittaa. Ole hyvä ja korjaa käyttöoikeutesi.';
$string['error:myrequests:user'] = 'Et saa suorittaa tätä pyyntöä toisen henkilön puolesta';
$string['error:no-more-course-choices'] = 'Sinulla ei ole enää kursseja, joista valita.<br/>
Näyttää siltä, että olet jo ilmoittautunut kaikille kursseille, joille tämä kuponki on voimassa.<br/>
<br/>Jos tämä on mielestäsi väärin, ota yhteyttä järjestelmän ylläpitäjään.';
$string['error:no_coupons_submitted'] = 'Kuponkejasi ei ole vielä käytetty.';
$string['error:nopermission'] = 'Sinulla ei ole lupaa tehdä tätä';
$string['error:numeric_only'] = 'Tämän kentän on oltava numeerinen.';
$string['error:plugin_disabled'] = 'Kohort_sync-liitännäinen on poistettu käytöstä. Ota yhteyttä tukeen.';
$string['error:recipients-columns-missing'] = 'Tiedostoa ei voitu vahvistaa. Oletko varma, että syötit oikeat sarakkeet ja erottimen?<br/>
Seuraavat sarakkeet <i>pakko</i> olla läsnä ensimmäisellä rivillä nimi täsmälleen kuten: {$a}';
$string['error:recipients-email-invalid'] = 'Sähköpostiosoite {$a->email} on virheellinen. Ole hyvä ja korjaa se csv-tiedostossa.';
$string['error:recipients-empty'] = 'Anna vähintään yksi käyttäjä.';
$string['error:recipients-extension'] = 'Voit ladata vain .csv-tiedostoja.';
$string['error:recipients-invalid'] = 'Tiedostoa ei voitu vahvistaa. Oletko varma, että syötit oikeat sarakkeet ja erottimen?';
$string['error:recipients-max-exceeded'] = 'Csv-tiedostosi on ylittänyt maksimissaan 10 000 kuponkikäyttäjää. Ole hyvä ja rajoita sitä.';
$string['error:required'] = 'Tämä kenttä on pakollinen.';
$string['error:sessions-expired'] = 'Istuntosi on vanhentunut. Yritä uudelleen.';
$string['error:unable_to_enrol'] = 'Tapahtui virhe yritettäessä ilmoittautua uudelle kurssille. Ota yhteyttä tukeen.';
$string['error:validate-courses'] = 'Kurssin vahvistusvirheet:
{$a}';
$string['error:validate-groupings'] = 'Validointivirheiden ryhmittely:<br/>{$a}';
$string['error:wrong_code_length'] = 'Anna numero väliltä 6 ja 32.';
$string['error:wrong_doc_page'] = 'Yrität päästä sivulle, jota ei ole olemassa.';
$string['error:wrong_image_size'] = 'Ladatussa taustassa ei ole vaadittua kokoa. Lataa kuva, jonka suhde on 210 mm 297 mm.';
$string['event:coupon:cohortreplaced'] = 'Kuponkikohortti korvattu';
$string['event:coupon:coursereplaced'] = 'Kuponkikurssi korvattu';
$string['event:coupon:used'] = 'Kuponki lunastettiin';
$string['eventelementcreated'] = 'Mallipohjaelementti luotu';
$string['eventelementdeleted'] = 'Template-elementti poistettu';
$string['eventelementupdated'] = 'Mallipohjaa päivitetty';
$string['eventpagecreated'] = 'Mallisivu luotu';
$string['eventpagedeleted'] = 'Mallisivu poistettu';
$string['eventpageupdated'] = 'Mallisivu päivitetty';
$string['eventtemplatecreated'] = 'Malline luotu';
$string['eventtemplatedeleted'] = 'Malline poistettu';
$string['eventtemplateupdated'] = 'Mallipohja päivitetty';
$string['exampledatawarning'] = 'Osa näistä arvoista voi olla vain esimerkki, jolla varmistetaan elementtien sijoittelu.';
$string['excluding'] = 'pois lukien {$a}';
$string['expiration:date'] = 'Päivämäärä';
$string['expiration:duration'] = 'Kesto';
$string['expiration:none'] = 'Ei mitään';
$string['expirydate'] = 'Viimeinen käyttöpäivä';
$string['extendaccess'] = '{$a} lisää';
$string['extendenrol:abort-no-users'] = 'Virhe: ei löytynyt käyttäjiä, joille ilmoittautumisia voidaan laajentaa<br/>
Käyttäjät voivat joko olla kaikki ilmoittautuneet toistaiseksi tai tälle kurssille / näille kursseille ei löydy käyttäjiä.';
$string['extendusers:recipient'] = 'Vastaanottajat';
$string['extendusers:recipient:me'] = 'Minä itse';
$string['extendusers:recipient:users'] = 'Ilmoitettu käyttäjä(t)';
$string['extendusers:recipient_help'] = 'Tämä asetus ilmaisee, kuka saa kuponkikoodit tai tiedostot';
$string['findbatches:noselectionstring'] = 'Yhtään erää ei ole vielä valittu';
$string['findbatches:placeholder'] = '... valitse erät ...';
$string['findcohortcourses:noselectionstring'] = 'ei vielä tehty valintaa';
$string['findcohorts:noselectionstring'] = 'ei vielä valittuja kohortteja';
$string['findcohorts:placeholder'] = '... valitse kohortti (kohortit) ...';
$string['findcourses'] = 'Sallitut kurssit';
$string['findcourses:noselectionstring'] = 'ei vielä valittuja kursseja';
$string['findcourses:placeholder'] = '... valitse kurssi(t) ...';
$string['findcourses_help'] = 'Valitut / lisätyt kurssit ovat ainoat kurssit, joilla käyttäjä saa luoda kuponkeja<br/>
Huomatkaa <i>on</i> valintaa varten. Tätä kenttää ei voi jättää tyhjäksi, jolloin kaikki kurssit voidaan valita';
$string['findusers:noselectionstring'] = 'käyttäjä ei ole vielä valittu';
$string['findusers:placeholder'] = '... valitse käyttäjä ...';
$string['font'] = 'Kirjasin';
$string['font_help'] = 'Tätä elementtiä luotaessa käytetty kirjasin.';
$string['fontcolour'] = 'Väri';
$string['fontcolour_help'] = 'Kirjasimen väri.';
$string['fontsize'] = 'Koko';
$string['fontsize_help'] = 'Kirjasimen koko pisteissä.';
$string['forcelogo_exp'] = '<i>Jos logon valinta on poistettu käytöstä tältä käyttäjältä, sinä <b>pakko</b> valitse pudotusvalikosta oletuslogo, joka koskee kaikkia tämän käyttäjän pyytämiä kuponkeja</i>';
$string['forcerole_exp'] = '<i>Jos roolivalinta on poistettu käytöstä tältä käyttäjältä, sinun <b>pakko</b> valitse pudotusvalikosta oletusrooli, joka koskee kaikkia tämän käyttäjän pyytämiä kuponkeja</i>';
$string['generator:export:mail:body'] = 'Hyvä {$a->fullname},<br /><br />
Saat tämän viestin, koska uusia kuponkeja on syntynyt.<br/>
Kupongit ovat ladattavissa osoitteesta {$a->downloadlink} (edellyttää kirjautumista Moodleen).<br />
Huomaa, että tätä linkkiä voi käyttää vain kerran. Kun olet ladannut luodut kupongit, tätä linkkiä ei voi enää käyttää.<br />
Ystävällisin terveisin,<br /><br />
{$a->signoff}';
$string['generator:export:mail:subject'] = 'Kupongit valmiina ladattavaksi';
$string['generator:extendenrolment:invalidcourse'] = 'Virheellinen kurssi';
$string['generator:uselogo'] = 'Luo PDF-tiedosto logolla (ja staattisilla teksteillä)';
$string['generator:usetemplate'] = 'Luo PDF-tiedosto mallista';
$string['generatorsettings'] = 'Koodigeneraattorin asetukset';
$string['generatortype'] = 'Lähdemenetelmä';
$string['heading:administration'] = 'Hallitse';
$string['heading:amountForm'] = 'Määräasetukset';
$string['heading:cohortandvars'] = 'Valitse kuponkimuuttujat, kohortti(t) ja kurssien ilmoittautumismuuttujat';
$string['heading:cohortlinkcourses'] = 'Linkki kurssit kohortti (t)';
$string['heading:coupon_type'] = 'Kupongin tyyppi';
$string['heading:courseandvars'] = 'Valitse kuponkimuuttujat, kurssi(t) ja kurssien ilmoittautumismuuttujat';
$string['heading:coursegroupingandvars'] = 'Valitse kuponkimuuttujat, kurssiryhmittely ja ilmoittautumismuuttujat';
$string['heading:coursegroups'] = 'Yhdistä kurssiryhmät valittuihin kursseihin';
$string['heading:csvForm'] = 'CSV-asetukset';
$string['heading:expiration_settings'] = 'Vanhenemisasetukset';
$string['heading:extendenrolment'] = 'Ilmoittautumislaajennus';
$string['heading:general_settings'] = 'Viimeiset asetukset';
$string['heading:generatecoupons'] = 'Luo kuponkeja';
$string['heading:generatormethod'] = 'Valitse, miten haluat luoda kupongit';
$string['heading:imageupload'] = 'Lataa kuva';
$string['heading:info'] = 'Tiedot';
$string['heading:input_cohorts'] = 'Valitse kohortti(t)';
$string['heading:input_coupon'] = 'Syötä kuponkikoodi';
$string['heading:input_course'] = 'Valitse kurssi(t)';
$string['heading:input_groups'] = 'Valitse ryhmät';
$string['heading:inputcoupons'] = 'Syötä kuponkikoodi';
$string['heading:label_instructions'] = 'Ohjeet';
$string['heading:mailsettings'] = 'Sähköpostiasetukset';
$string['heading:manualForm'] = 'Manuaaliasetukset';
$string['height'] = 'Korkeus';
$string['height_help'] = 'PDF-tiedoston korkeus millimetreinä. A4-arkin korkeus on 297 mm ja Letter-arkin 279 mm.';
$string['here'] = 'täällä';
$string['image'] = 'Kuva';
$string['import:voucher:confirm'] = 'Tuo tiedot block_voucherista';
$string['import:voucher:desc'] = 'Tuo kaikki saatavilla olevat ja sovellettavat tositetiedot block_voucherista.<br/>
Tuomme (yritämme) kaikki tositteet, linkitetyt kurssi-/kohorttitiedot, sähköpostimallit ja PDF-mallit, vaikka
voimme <i>ei</i> takaa täyden tuonnin ilman virheitä.<br/>
Peruskuponkikoodien ja linkitettyjen tietojen tuonti onnistuu kuitenkin todennäköisimmin ilman ongelmia.';
$string['indefinite'] = 'Epämääräinen';
$string['intfsettings'] = 'Liitäntäasetukset';
$string['invalidcode'] = 'Virheellinen koodi annettu.';
$string['invalidcolour'] = 'Virheellinen väri valittu, anna kelvollinen HTML-värinimi tai kuusi- tai kolminumeroinen heksadesimaaliväri.';
$string['invalidelementwidthorheightnotnumber'] = 'Anna kelvollinen numero.';
$string['invalidelementwidthorheightzeroallowed'] = 'Anna numero, joka on suurempi tai yhtä suuri kuin 0.';
$string['invalidelementwidthorheightzeronotallowed'] = 'Anna numero, joka on suurempi kuin 0.';
$string['invalidheight'] = 'Korkeuden on oltava voimassa oleva luku, joka on suurempi kuin 0.';
$string['invalidmargin'] = 'Marginaalin on oltava voimassa oleva luku, joka on suurempi kuin 0.';
$string['invalidposition'] = 'Valitse positiivinen numero sijalle {$a}.';
$string['invalidwidth'] = 'Leveyden on oltava voimassa oleva luku, joka on suurempi kuin 0.';
$string['knowncourses'] = 'Tunnettuja kursseja';
$string['label:alternative_email'] = 'Vaihtoehtoinen sähköpostiosoite';
$string['label:alternative_email_help'] = 'Lähetä kuponkeja oletuksena tähän sähköpostiosoitteeseen.';
$string['label:api_enabled'] = 'Ota API käyttöön';
$string['label:api_enabled_desc'] = 'Kuponki-API:n avulla kuponkeja voi luoda ulkoisesta järjestelmästä.';
$string['label:api_password'] = 'API-tunnus';
$string['label:api_password_desc'] = 'Salasana, jota voidaan käyttää kupongin luomiseen API:n avulla.';
$string['label:api_user'] = 'API-käyttäjä';
$string['label:api_user_desc'] = 'Käyttäjänimi, jota voidaan käyttää kupongin luomiseen API:n avulla.';
$string['label:batchid'] = 'Erän nimi';
$string['label:batchid_help'] = 'Voit nimetä erän, jotta tunnistat sen myöhemmin.<br/>
Erän nimen avulla löydät luodut kupongit myöhemmin.<br/>
Jos et anna erälle nimeä, nimi luodaan automaattisesti.';
$string['label:buttonclass'] = 'Painike/linkki-luokka';
$string['label:buttonclass_desc'] = 'Valitse painikeluokka; tämä vaikuttaa siihen, miten linkit näytetään';
$string['label:ccactivatesuspended'] = 'Aktivoi uudelleen keskeytetyt ilmoittautumiset (vain kurssikupongit)?';
$string['label:ccactivatesuspended_help'] = 'Jos käyttäjä yrittää lunastaa kuponkikoodin ja hänen ilmoittautumisensa kurssille on <i>keskeytetty</i>, asetus päivittää ilmoittautumisen ja aktivoi sen uudelleen. Tarvittaessa myös aloituspäivä ja kesto korjataan. Jos asetus ei ole käytössä, keskeytettyjä ilmoittautumisia ei muuteta.';
$string['label:ccupdateactiveenrolments'] = 'Aktivoidaanko ilmoittautumiset?';
$string['label:ccupdateactiveenrolments_help'] = 'Kun se on käytössä, nykyisiä ilmoittautumisia päivitetään (eli ilmoittautumisen yksityiskohtia, kuten aloitus- ja lopetuspäivämäärää, päivitetään tarvittaessa)';
$string['label:claimworkflow'] = 'Kuponki, joka vaatii työnkulkua';
$string['label:claimworkflow_help'] = 'Tämä asetus muuttaa tapaa, jolla kuponkeja haetaan. Tällä hetkellä tämä toimii VAIN kurssityyppisille kupongeille. Määritellyt työnkulut:<br/>{$a}';
$string['label:cleanupage'] = 'Enimmäisikä?';
$string['label:cleanupage_help'] = 'Syötä käyttämättömän kupongin enimmäisikä ennen sen poistamista';
$string['label:cohort'] = 'Kohortti';
$string['label:connected_courses'] = 'Yhdistetty kurssi(t)';
$string['label:coupon_amount'] = 'Kuponkien määrä';
$string['label:coupon_amount_help'] = 'Tämä on se määrä kuponkeja, joka syntyy. Ole hyvä ja käytä tätä kenttää TAI kentän vastaanottajia, ei molempia.';
$string['label:coupon_code'] = 'Kuponkikoodi';
$string['label:coupon_code_flags'] = 'Koodigeneraattorin liput';
$string['label:coupon_code_flags_help'] = 'Valitse oletusmerkistö, jota käytetään kuponkikoodeja luotaessa';
$string['label:coupon_code_help'] = 'Kuponkikoodi on yksilöllinen koodi, joka on linkitetty jokaiseen yksittäiseen kuponkiin. Löydät tämän koodin kupongistasi.';
$string['label:coupon_code_length'] = 'Koodin pituus';
$string['label:coupon_code_length_help'] = 'Kuponkikoodin merkkien määrä.';
$string['label:coupon_cohorts'] = 'Kohortti (kohortit)';
$string['label:coupon_cohorts_help'] = 'Valitse yksi tai useampi kohortti, johon käyttäjät ilmoittautuvat.';
$string['label:coupon_connect_course'] = 'Lisää kurssi(t)';
$string['label:coupon_connect_course_help'] = 'Valitse kaikki kurssit, jotka haluat lisätä kohorttiin.
 <br /><b><i>Huomaa: </i></b>Kaikki käyttäjät, jotka ovat jo ilmoittautuneet tähän kohorttiin, ovat myös ilmoittautuneet valituille kursseille!';
$string['label:coupon_courses'] = 'Kurssi(t)';
$string['label:coupon_courses_help'] = 'Valitse kurssit, joille käyttäjät ilmoittautuvat.';
$string['label:coupon_email'] = 'Sähköpostiosoite';
$string['label:coupon_email_help'] = 'Tämä on sähköpostiosoite, johon luodut kupongit lähetetään.';
$string['label:coupon_groups'] = 'Lisää ryhmä(t)';
$string['label:coupon_groups_help'] = 'Valitse ryhmät, joihin haluat käyttäjien ilmoittautuvan kursseille ilmoittautumisen yhteydessä.';
$string['label:coupon_recipients'] = 'Vastaanottajat';
$string['label:coupon_recipients_help'] = 'Tämän kentän avulla voit ladata csv-tiedoston käyttäjille.';
$string['label:coupon_recipients_txt'] = 'Vastaanottajat';
$string['label:coupon_recipients_txt_help'] = 'Tässä kentässä voit tehdä lopulliset muutokset ladattuun csv-tiedostoon.';
$string['label:coupon_role'] = 'Rooli';
$string['label:coupon_role_help'] = 'Valitse rooli, jolla kupongit määritetään, tai jätä tyhjäksi määritettyä oletusarvoa varten (yleensä opiskelija).';
$string['label:coupon_type'] = 'Luo kuponkeja';
$string['label:coupon_type_help'] = 'Kuponkeja luodaan joko kurssin tai yhden tai useamman kohortin perusteella.';
$string['label:coursedisplay'] = 'Kurssinäytön nimeäminen';
$string['label:coursedisplay_help'] = 'Kurssin nimet näkyvät erilaisissa (kuponki)yleiskatsauksissa, joissa käytetään määritettyä nimeämiskäytäntöä';
$string['label:coursefullname'] = 'Kurssin koko nimi(t)';
$string['label:coursenameappendidnumber'] = 'Sisällytätkö idnumeron kurssin näyttönimeen?';
$string['label:coursenameappendidnumber_help'] = 'Jos asetettu, kurssin idnumero, jos läsnä, liitetään kurssin nimeämiseen.';
$string['label:courseshortname'] = 'Kurssin lyhyet nimet';
$string['label:current_image'] = 'Nykyinen Kupongin tausta';
$string['label:date_send_coupons'] = 'Lähetyspäivä';
$string['label:date_send_coupons_help'] = 'Päivämäärä Kupongit lähetetään vastaanottajalle (t).';
$string['label:defaultenrolmentperiod'] = 'Ilmoittautumisajan maksukyvyttömyys';
$string['label:defaultenrolmentperiod_help'] = 'Aseta 0 rajoittamattomaan ilmoittautumiseen';
$string['label:defaultgeneratecodesonly'] = 'Oletus "vain generatiiviset koodit"';
$string['label:defaultgeneratecodesonly_help'] = 'Tämä toimii oletusasetuksena generaattorille "vain generate codes"';
$string['label:defaultlogo'] = 'Oletuslogo';
$string['label:defaultlogo_help'] = 'Valitse logo, joka pakotetaan tämän käyttäjän kaikkiin kuponkeihin';
$string['label:defaultrole'] = 'Oletusrooli';
$string['label:defaultrole_help'] = 'Tämä on oletusrooli, jolla käyttäjät saavat määritettynä, kun he vaativat kuponkia';
$string['label:displayinputhelp'] = 'Näytä kupongin syöttöohjeteksti';
$string['label:displayinputhelp_help'] = 'Valitse tämä vaihtoehto, jos haluat näyttää loppukäyttäjille tekstin kupongin syöttökentän yläpuolella.';
$string['label:displayregisterhelp'] = 'Näytä rekisteröinnin ohjeteksti';
$string['label:displayregisterhelp_help'] = 'Valitse tämä vaihtoehto, jos haluat näyttää rekisteröintiohjetekstin rekisteröimättömälle loppukäyttäjälle.<br/>
Tämä näyttää lyhyen selityksen linkin yläpuolella lohkossa käyttäjät voivat klikata rekisteröidäkseen uuden tilin kuponkikoodilla.';
$string['label:email_body'] = 'Sähköpostiviesti';
$string['label:email_body_help'] = 'Sähköpostiviesti, joka lähetetään kuponkien vastaanottajille.';
$string['label:enablecleanup'] = 'Mahdollistaa käyttämättömien kuponkien siivoamisen?';
$string['label:enablecleanup_help'] = 'Valitse tämä vaihtoehto, jos haluat puhdistaa (poistaa) käyttämättömät kupongit automaattisesti';
$string['label:enableeditcohorts'] = 'Ota käyttöön muuttuvat kohorttikupongit?';
$string['label:enableeditcohorts_help'] = 'Käytössä olevia kohorttikuponkeja saa muokata. Tämä tarkoittaa, että näiden kuponkien kohorttiviittauksia voi muuttaa.<br/><strong>Ole varovainen, että tämä on kehittynyttä käyttäytymistä ja voi johtaa odottamattomiin sivuvaikutuksiin, riippuen siitä, miten kuponkeja käytetään.</strong>';
$string['label:enableeditcourses'] = 'Ota käyttöön kurssikuponkien muuttaminen?';
$string['label:enableeditcourses_help'] = 'Kun käytössä, kurssikuponkeja, jotka ovat olleet käyttämättömiä, saa muokata. Tämä tarkoittaa, että näiden kuponkien kurssiviitteitä voidaan muuttaa.<br/><strong>Ole varovainen, että tämä on kehittynyttä käyttäytymistä ja voi johtaa odottamattomiin sivuvaikutuksiin, riippuen siitä, miten kuponkeja käytetään.</strong>';
$string['label:enablemycouponsforru'] = 'Ota käyttöön "kuponkini"';
$string['label:enablemycouponsforru_help'] = 'Tämä asetus ottaa käyttöön/poistaa käytöstä taulukon pyyntökäyttäjille, jossa he voivat nähdä kupongit pitkin
statuksellaan (käytetty/käyttämätön) ja muilla tiedoilla';
$string['label:enablemyprogressforru'] = 'Ota käyttöön "my progress"';
$string['label:enablemyprogressforru_help'] = 'Tämä asetus mahdollistaa/poistaa käytöstä edistymisraportin kuponkikoodia pyytäville käyttäjille
jotka ovat heidän omistuksessaan.';
$string['label:enrolment_period'] = 'Ilmoittautumisaika';
$string['label:enrolment_period_help'] = 'Ajanjakso (päivinä) käyttäjä ilmoittautuu kursseille. Jos asetetaan 0, loppua ei myönnetä.';
$string['label:enrolment_perioddefault'] = 'Oletusilmoittautumisaika';
$string['label:enter_coupon_code'] = 'Syötä kuponkikoodisi tähän';
$string['label:extendperiod'] = 'Ilmoittautumisajan pidennys';
$string['label:extendperiod:desc'] = 'Määritä valinnainen jatkoaika alla. Jos <i>ei</i> käytössä tai asetettu 0, ilmoittautuminen muuttuu toistaiseksi ilmoittautumiseksi';
$string['label:extendusers:desc'] = 'Valitse yksi tai useampi käyttäjä alapuolelta.<br/>
Näet vain käyttäjät, joilla on <i>käsikirja</i> ilmoittautuminen ja on päättymispäivä asettaa niiden ilmoittautumiset.';
$string['label:font'] = 'Kirjasin, jota käytetään PDF:ssä';
$string['label:font_help'] = 'Valitse PDF-tiedostoa luotaessa käytettävä kirjasin. Useimmissa tapauksissa oletusasetukset riittävät.<br/>
Jos tarvitset erityistä kielitukea (kyrillinen, arabi, farsi jne.), voit valita toisen fontin.
';
$string['label:forceenableemailregistration'] = 'Force mahdollistaa itserekisteröinnin sähköpostitse';
$string['label:forceenableemailregistration_help'] = 'Jos tämä on käytössä, ihmiset voivat rekisteröityä sähköpostin todentamisen kautta, vaikka tämä olisikin pois käytöstä itserekisteröintimenetelmänä.';
$string['label:courses_to_show_in_findcourses_dropdown'] = 'Pudotusvalikossa näytettävät kurssit';
$string['label:courses_to_show_in_findcourses_dropdown_help'] = 'Anna niiden kurssien tunnisteet, jotka haluat näyttää pudotusvalikossa. Erota tunnisteet pilkulla.<br><br>
<b>Esimerkki:</b> 123,2,1,5,45';
$string['label:forcelogo'] = 'Pakotettu logo';
$string['label:forcelogo_help'] = 'Valitse logo, joka pakotetaan tämän käyttäjän kaikkiin kuponkeihin';
$string['label:forcerole'] = 'Pakotettu rooli';
$string['label:forcerole_help'] = 'Valitse rooli, joka pakotetaan tämän käyttäjän kaikkiin kuponkeihin';
$string['label:generate_pdfs'] = 'Luo erilliset PDF-tiedostot';
$string['label:generate_pdfs_help'] = 'Tässä voit valita, haluatko vastaanottaa kuponkeja joko yksittäisessä tiedostossa vai jokaisessa kupongissa erillisessä PDF-tiedostossa.';
$string['label:generatecodesonly'] = 'Luo vain koodeja';
$string['label:generatecodesonly_help'] = 'Jos otat tämän vaihtoehdon käyttöön, vain koodit luodaan.<br/>
Tämä tarkoittaa, että täydellinen postitusvaihtoehto ja PDF-tiedostojen luominen ohitetaan!';
$string['label:groupingselectactiveonly'] = 'Vain aktiivisia ilmoittautumisia?';
$string['label:groupingselectactiveonly_help'] = 'Jos ei ole valittuna, kaikki kurssit tarkistetaan ilmoittautumisten varalta, myös aktiiviset.<br/>
Tämä tarkoittaa, että jopa passiiviset / vanhentuneet ilmoittautumiset lasketaan kursseille, joille kuponkia lunastava käyttäjä on ilmoittautunut.<br/>
Kaikki kurssit, jotka lunastava henkilö voi valita, korvataan kursseista, jotka hän on alreay kirjoilla';
$string['label:hidetabs'] = 'Piilotettavat välilehdet';
$string['label:hidetabs_help'] = 'Valitse välilehdet, joita et käytä, ja haluat piilottaa ne käyttöliittymästä.';
$string['label:image'] = 'Kupongin tausta';
$string['label:image_desc'] = 'Syntyneisiin kuponkeihin sijoitettava tausta';
$string['label:info_coupon_cohort_courses'] = 'Tietoa sivulla: Kohorttikurssit';
$string['label:info_coupon_cohorts'] = 'Tietoa sivulla: Valitse kohortit';
$string['label:info_coupon_confirm'] = 'Tietoa sivulla: Vahvista kuponki';
$string['label:info_coupon_course'] = 'Tietoa sivulla: Valitse kurssi';
$string['label:info_coupon_course_groups'] = 'Tietoa sivulla: Valitse kurssiryhmät';
$string['label:info_coupon_type'] = 'Tietoa sivulla: Valitse kuponkityyppi';
$string['label:info_desc'] = 'Lomakkeen yllä esitetyt tiedot.';
$string['label:info_imageupload'] = 'Tietoa sivulla: Lataa kuva';
$string['label:logo'] = 'Kupongin logo/tausta';
$string['label:mailusers'] = 'Lähetä kuponkeja sähköpostitse valituille kurssin osallistujille.';
$string['label:max_coupons'] = 'Kupongin enimmäismäärä';
$string['label:max_coupons_desc'] = 'Kuponkien määrä, joka voidaan luoda kerralla.';
$string['label:no_courses_connected'] = 'Tähän kohorttiin ei liity kursseja.';
$string['label:no_groups_selected'] = 'Näihin kursseihin ei ole vielä yhdistetty ryhmiä.';
$string['label:personalsendpdf'] = 'Lähetä PDF personoiduilla kuponkeilla?';
$string['label:personalsendpdf_help'] = 'Jos käytössä, tämä sisältää PDF-tiedoston lähetettäessä kuponkeja henkilökohtaisille vastaanottajille.<br/>
Huomaa, että kun tämä on poistettu käytöstä, henkilökohtaisten kuponkien vastaanottajien sähköposti <i>pitäisi</i> on kuponkikoodikenttä/template muuttuja.<br/>
Jos tämä mallimuuttuja puuttuu eikä PDF-tiedostoa lähetetä mukana, vastaanottaja ei tietäisi, mihin kuponkikoodiin syötetään.
';
$string['label:redirect_url'] = 'Uudelleenohjaus URL';
$string['label:redirect_url_help'] = 'Kohdekäyttäjille lähetetään kuponkikoodin syöttämisen jälkeen.';
$string['label:renderqrcode'] = 'Käytä QR-koodia?';
$string['label:renderqrcode_help'] = 'Ota tämä vaihtoehto käyttöön tai poista se käytöstä, jos haluat sisällyttää QR-koodit generoituun PDF-tiedostoon.';
$string['label:selected_cohort'] = 'Valitut kohortit';
$string['label:selected_courses'] = 'Valitut kurssit';
$string['label:selected_groups'] = 'Valittu ryhmä(t)';
$string['label:seperatepersonalcoupontab'] = 'Lisää erillinen henkilökohtainen kuponki-välilehti?';
$string['label:seperatepersonalcoupontab_help'] = 'Jos käytössä, tämä sisältää ylimääräisen välilehden, joka on yksilöity kupongeiksi.<br/>
Tietenkin oletusarvoisesti käytetyt / käyttämättömät kuponkivälilehdet ovat käytettävissä riippumatta siitä, mitä ja henkilökohtaisia kuponkeja <i>Tahdon</i> Ole aina käytettävissä noissa välilehdissä.<br/>
Näin ollen tämä asetus ei vaikuta käytettyihin/käyttämättömiin kuponkejanappeihin.
';
$string['label:showform'] = 'Generaattorivaihtoehdot';
$string['label:type_cohorts'] = 'Ilmoittautuminen kohortissa (kohorteissa)';
$string['label:type_course'] = 'Kurssin ilmoittautuminen';
$string['label:type_coursegrouping'] = 'Kurssiryhmittely (valitse X Y-kursseista ilmoittautuaksesi)';
$string['label:use_alternative_email'] = 'Lähetä vaihtoehtoiseen sähköpostiin';
$string['label:use_alternative_email_help'] = 'Kun valittuna, se käyttää oletuksena Alternative-sähköpostikentässä annettua sähköpostiosoitetta.';
$string['label:useloginlayoutonsignup'] = 'Käytätkö \'kirjautumis\' sivun asettelua sisäiseen kirjautumiseen?';
$string['label:useloginlayoutonsignup_help'] = 'Jos käytössä, tämä käyttää sisäisen kirjautumissivun oletuskirjautumissivuasettelua.<br/>
Tämä tarkoittaa, että kirjautumissivu on riisuttu kaikista ylä- ja alatunnisteista, ja tarjoaa vain itse kirjautumislomakkeen.';
$string['label:users'] = 'Käyttäjä(t)';
$string['label:wf2abortifanyenrolled'] = 'Työnkulku 2: keskeytä käsittely, jos kaikki ilmoittautuneet?';
$string['label:wf2abortifanyenrolled_help'] = 'Kun käytetään työnkulkua 2, tämän asetuksen ottaminen käyttöön ilmaisee, keskeytämmekö prosessin (siis emme vaadi kuponkia)
Kun käyttäjä on <i>ei</i> ilmoittautunut kaikkiin kursseihin (tarkistettu) tai jos luomme / päivitämme kaikki ilmoittautumiset.';
$string['landscape'] = 'Maisema';
$string['languageoptions'] = 'Pakon kieli';
$string['leftmargin'] = 'Vasen marginaali';
$string['leftmargin_help'] = 'Tämä on PDF:n vasen marginaali millimetreinä.';
$string['letters'] = 'Pienemmät kirjaimet';
$string['load'] = 'Lataa';
$string['load_mailtemplate'] = 'Sähköpostimallipohja';
$string['load_mailtemplate_help'] = 'Valitse postimalli. Varo: tämä päivittää sivun lataamaan postimallin sisällön';
$string['loadtemplate'] = 'Kuormitusmalli';
$string['loadtemplatemsg'] = 'Haluatko varmasti ladata tämän mallin? Tämä poistaa kaikki olemassa olevat sivut ja elementit tälle varmenteelle.';
$string['logo:default'] = 'Oletuslogo';
$string['logo:none'] = 'Älä käytä logoa';
$string['logomanager:desc'] = 'Hallinnoi kuponkien PDF-tiedostoissa käytettäviä logoja.<br/>
Kiinnitä huomiota lataamiesi kuvien kokoon.<br/>
Käytä <i>mieluiten</i> vain 300 dpi:n A4-kuvia (2480 × 3508 kuvapistettä).<br/>
<i>Kaikki</i> muut kuvakoot voivat aiheuttaa odottamattomia tuloksia.
';
$string['mailtemplates'] = 'Sähköpostimallien hallinta';
$string['mailtemplates:title'] = 'Sähköpostimallien hallinta';
$string['managetemplates'] = 'Hallitse malleja';
$string['managetemplatesdesc'] = 'Tämä linkki vie sinut uudelle näytölle, jossa voit hallita Template-toimintojen käyttämiä malleja kursseilla.';
$string['massaction'] = 'Valitse massatoiminta';
$string['messageprovider:coupon_notification'] = 'Kuponkeja luotu ilmoitus';
$string['messageprovider:coupon_task_notification'] = 'Omat kupongit lähetetty ilmoitus';
$string['missing_config_info'] = 'Laita lisätietosi tähän - asetetaan lohkon globaaliin kokoonpanoon.';
$string['modify'] = 'Muokkaa';
$string['name'] = 'Nimi';
$string['nametoolong'] = 'Olet ylittänyt nimelle sallitun enimmäispituuden';
$string['noimage'] = 'Ei kuvaa';
$string['notemplates'] = 'Ei malleja';
$string['notify:already_enrolled_in_course_list'] = 'Olet jo ilmoittautunut kurssille (kursseille): {$a}';
$string['notify:already_enrolled_in_course_list_all_suspended'] = 'Olet jo ilmoittautunut: {$a->suspendedcourses}. Kaikki nämä ilmoittautumiset keskeytetään.';
$string['notify:already_enrolled_in_course_list_with_suspended'] = 'Olet jo aktiivisesti kirjoilla: {$a->activecourses}. Sinulla on passiivinen ilmoittautumiset: {$a->suspendedcourses}';
$string['notify:already_enrolled_in_courses'] = 'Olet jo ilmoittautunut';
$string['notify:now_enrolled_in_courses'] = 'Olet nyt kirjoilla kurssilla (t): {$a}';
$string['numbersuffix_nd_as_in_second'] = 'nd';
$string['numbersuffix_rd_as_in_third'] = 'rd';
$string['numbersuffix_st_as_in_first'] = 'st';
$string['numcourses'] = 'Valittavien kurssien maksimimäärä';
$string['numeric'] = 'Numerot';
$string['options'] = 'Valinnat';
$string['othersettings'] = 'Muut asetukset';
$string['page'] = 'Sivu {$a}';
$string['page:generate_coupon.php:title'] = 'Luo kuponkeja';
$string['page:generate_coupon_step_five.php:title'] = 'Luo kuponkeja';
$string['page:generate_coupon_step_four.php:title'] = 'Luo kuponkeja';
$string['page:generate_coupon_step_three.php:title'] = 'Luo kuponkeja';
$string['page:generate_coupon_step_two.php:title'] = 'Luo kuponkeja';
$string['page:unused_coupons.php:title'] = 'Käyttämättömät kupongit';
$string['pdf-meta:keywords'] = 'Moodle-kuponki';
$string['pdf-meta:subject'] = 'Moodle-kuponki';
$string['pdf-meta:title'] = 'Moodle-kuponki';
$string['pdf:titlename'] = 'Moodle-kuponki';
$string['pdf_generated'] = 'Kupongit on liitetty tähän sähköpostiin PDF-tiedostoina.<br /><br />';
$string['pdfmerge'] = 'PDF-tuloste';
$string['pdfsettings'] = 'PDF-asetukset';
$string['pluginname'] = 'Kuponki';
$string['portrait'] = 'Muotokuva';
$string['posx'] = 'Asema X';
$string['posx_help'] = 'Tässä asennossa millimetreinä vasemmasta yläkulmasta toivot elementin vertailupisteen paikantuvan x:n suuntaan.';
$string['posy'] = 'Asema Y';
$string['posy_help'] = 'Tämä on asento millimetreinä vasemmasta yläkulmasta, jonka toivot elementin vertailupisteen paikantavan y-suuntaan.';
$string['preview-pdf'] = 'Esikatselu PDF';
$string['print'] = 'Tulosta';
$string['privacy:metadata:block_coupon'] = 'Kuponkilohko tallentaa kuponki-/kuponkikoodeja ja linkittää käyttäjiä, jotka ovat väittäneet';
$string['privacy:metadata:block_coupon:claimed'] = 'Onko kuponki lunastettu';
$string['privacy:metadata:block_coupon:email_body'] = 'Sen sähköpostin sisältö, josta lähetetään (henkilökohtainen) kuponki, jos ollenkaan';
$string['privacy:metadata:block_coupon:for_user_email'] = 'Henkilön sähköpostiosoite, johon (henkilökohtainen) kuponki lähetetään, jos lainkaan';
$string['privacy:metadata:block_coupon:for_user_gender'] = 'Sen henkilön sukupuoli, jolle (henkilökohtainen) kuponki lähetetään, jos ollenkaan';
$string['privacy:metadata:block_coupon:for_user_name'] = 'Sen henkilön nimi, jolle (henkilökohtainen) kuponki lähetetään, jos ollenkaan';
$string['privacy:metadata:block_coupon:roleid'] = 'Annettava roolitunnus / annettu kuponki';
$string['privacy:metadata:block_coupon:submission_code'] = 'Kupongin tilauskoodi';
$string['privacy:metadata:block_coupon:timecreated'] = 'Aika, jolloin ennätys luodaan';
$string['privacy:metadata:block_coupon:timeexpired'] = 'Kupongin viimeinen voimassaolopäivä';
$string['privacy:metadata:block_coupon:timemodified'] = 'Ajankohta, jolloin tietuetta muutetaan';
$string['privacy:metadata:block_coupon:userid'] = 'Moodle-käyttäjän ensisijainen tietokanta-avain';
$string['privacy:metadata:block_coupon_requests:clientref'] = 'Asiakkaan viite';
$string['privacy:metadata:block_coupon_requests:configuration'] = 'Erityinen kokoonpano';
$string['privacy:metadata:block_coupon_requests:denied'] = 'Hylättiinkö pyyntö vai ei';
$string['privacy:metadata:block_coupon_requests:finalized'] = 'Se, viimeisteltiinkö pyyntö vai ei';
$string['procid'] = 'Prosessin tunniste';
$string['promo'] = 'Kuponkiliitännäinen Moodlelle';
$string['promodesc'] = 'Tämä liitännäinen on Sebsoft Managed Hosting & Software Developmentin kirjoittama
(<a href=\'http://www.sebsoft.nl/\' target=\'_new\'>http://sebsoft.nl</a>).<br /><br />
{$a}<br /><br />';
$string['rearrangeelements'] = 'Uudelleensijoituselementit';
$string['rearrangeelementsheading'] = 'Vedä ja pudota elementtejä muuttaaksesi missä ne on sijoitettu varmenteeseen.';
$string['recipient:gender'] = 'Sukupuoli';
$string['recipient:name'] = 'Vastaanottajan nimi';
$string['recipient:none'] = 'Ei mitään';
$string['recipient:selected:users'] = 'Valitut käyttäjät';
$string['recipients'] = 'Vastaanottajat';
$string['refpoint'] = 'Referenssipisteen sijainti';
$string['refpoint_help'] = 'Viitepiste on elementin sijainti, josta sen x- ja y-koordinaatit on määritetty. Se ilmaistaan elementin keskellä tai kulmissa näkyvällä \'+\':lla.';
$string['remove-count'] = 'Tämä poistaa <i>{$a}</i> kuponki(a)';
$string['removecourse'] = 'Poista kurssi \'{$a}\' vaihtoehdoista';
$string['replacecohorts'] = 'Korvaa kohortti(t)';
$string['replacecohorts:err:nocoupons'] = 'Nostamattomia kohorttityyppisiä kuponkeja ei ole olemassa';
$string['replacecourses'] = 'Korvaa kurssi(t)';
$string['replacecourses:err:nocoupons'] = 'Ei noutamattomia kurssityyppisiä kuponkeja';
$string['replacetemplate'] = 'Korvaa';
$string['report:cohorts'] = 'Kohortti';
$string['report:coupon_code'] = 'Tilauskoodi';
$string['report:dateformat'] = '%d-%m-%Y %H:%M:%S';
$string['report:dateformatymd'] = '%d-%m-%Y';
$string['report:download-excel'] = 'Lataa käyttämättömät kupongit';
$string['report:enrolperiod'] = 'Ilmoittautumisaika';
$string['report:for_user_email'] = 'Suunniteltu';
$string['report:for_user_name'] = 'Vastaanottajan nimi';
$string['report:heading:action'] = 'Toiminto(t)';
$string['report:heading:cohortname'] = 'Kohortti (kohortit)';
$string['report:heading:coupon'] = 'Kuponki';
$string['report:heading:couponcode'] = 'Käytetty koodi';
$string['report:heading:coursename'] = 'Kurssin nimi';
$string['report:heading:coursetype'] = 'Kurssityyppi';
$string['report:heading:datecomplete'] = 'Valmistumispäivä';
$string['report:heading:datestart'] = 'Aloituspäivä';
$string['report:heading:errormessage'] = 'Virhe';
$string['report:heading:errortype'] = 'Tyyppi';
$string['report:heading:grade'] = 'Arvosana';
$string['report:heading:iserror'] = 'Onko virhe?';
$string['report:heading:status'] = 'Tila';
$string['report:heading:timecreated'] = 'Päivämäärä';
$string['report:heading:type'] = 'Tyyppi';
$string['report:heading:user'] = 'Käyttäjä';
$string['report:immediately'] = 'Heti';
$string['report:issend'] = 'Lähetetään';
$string['report:owner'] = 'Omistaja';
$string['report:senddate'] = 'Lähetyspäivä';
$string['report:status_completed'] = 'Kurssi suoritettu';
$string['report:status_not_started'] = 'Kurssi ei ole vielä alkanut';
$string['report:status_started'] = 'Kurssi alkoi';
$string['report:timeexpired'] = 'Vanhenee';
$string['request:accept:content'] = '<p>Hyvä {$a->fullname}</p>,
<p>Saat tämän viestin, koska pyytämäsi kupongit on luotu.<br/>
Kupongit ovat ladattavissa verkko-oppimisympäristöstä.<br /><br />
Klikkaa {$a->downloadlink} saadaksesi kuponkeja</p>{$a->custommessage}
<p>Ystävällisin terveisin,<br /><br />
{$a->signoff}</p>';
$string['request:accept:custommessage'] = '<p>Seuraava huomautus on lisätty sinulle: {$a}</p>';
$string['request:accept:heading'] = 'Hyväksy tämä kuponkipyyntö';
$string['request:accept:subject'] = 'Kuponkipyyntö hyväksytty.';
$string['request:adduser:heading'] = 'Lisää käyttäjä, joka voi tehdä kuponkipyyntöjä';
$string['request:adduser:info'] = 'Valitse käyttäjä, joka saa tehdä kuponkipyyntöjä alla.<br/>
Voit aloittaa kirjoittamalla alla olevaan valitsimeen rajataksesi käyttäjähakuasi.<br/>
Kun valitsit käyttäjän, klikkaa seuraavaksi ja sinut ohjataan edelleen määrittämään asetuksia tälle käyttäjälle.
';
$string['request:coupons'] = 'Pyydä kuponkeja';
$string['request:deny:heading'] = 'Kiellä tämä kuponkipyyntö';
$string['request:deny:subject'] = 'Kuponkipyyntö evätty.';
$string['request:info'] = 'Pyyntö {$a->amount} kuponkeja';
$string['request:message'] = 'Käyttäjäviesti';
$string['request:sendmessage'] = 'Ilmoittaa käyttäjälle?';
$string['requestusersettings'] = 'Pyydä käyttäjäasetuksia';
$string['requestusersettings_desc'] = 'Tässä osiossa on vaihtoehtoja rajoittaa kuponkipyynnön käyttäjien rajapintoja.<br/>
Nämä asetukset on erityisesti otettu käyttöön rajoittamaan sitä, mitä käyttäjät voivat nähdä.<br/>
GDPR:n noudattamiseksi voit halutessasi poistaa joitakin näistä vaihtoehdoista käytöstä.';
$string['required:atleastonecohortorcourse'] = 'Valitse vähintään yksi kurssi tai kohortti.';
$string['requiredtimenotmet'] = 'Kurssilla on oltava vähintään {$a->requiredtime} minuuttia, ennen kuin voit käyttää tätä todistusta.';
$string['revert:confirm'] = 'Ymmärrän ja haluan palauttaa muutokset.';
$string['revert:mod'] = 'Tämä on yhden kohteen reversio levylle ID {$a}:llä.';
$string['revert:numfailed'] = '{$a} uusintaversioita ei voitu tehdä (tiedot eivät enää vastaa oikeaa/nykytilaa tai kuponkia vaadittiin).';
$string['revert:numsuccess'] = '{$a} kuponkia on palautettu.';
$string['revert:proc'] = 'Tämä on erän versio tietueista, joiden prosessitunnus on {$a}.';
$string['revertcohortmod'] = 'Peru kohortin muokkaukset.';
$string['revertcohortmod:descriptor'] = '<div class="alert alert-info">Olet palauttamassa {$a->numitems} kuponkiin tehtyjä kohorttimuokkauksia.<br/>
{$a->extinfo}<br/>
Peruutus tarkoittaa, että kumoamme toiminnon, jossa kohortti {$a->fromname} ({$a->fromidnumber}) päivitettiin {$a->toname} ({$a->toidnumber}).<br/><br/>
Huomaa, että asiaankuuluvat muokkaustietueet poistetaan osana prosessia.
</div>';
$string['revertcoursemod'] = 'Kumoa kurssimuutokset.';
$string['revertcoursemod:descriptor'] = '<div class="alert alert-info">Olet aikeissa palauttaa kurssimuutokset, jotka on tehty {$a->numitems} kuponkiin.<br/>
{$a->extinfo}<br/>
Palauttaminen tarkoittaa, että kumoamme toiminnon, jossa kurssi {$a->fromname} ({$a->fromidnumber}) päivitettiin {$a->toname} ({$a->toidnumber}).<br/><br/>
Huomaa, että asiaankuuluvat muokkaustietueet poistetaan osana prosessia.
</div>';
$string['revertmod'] = 'Peru kohteen muokkaus.';
$string['revertproc'] = 'Peru muokkaus.';
$string['rightmargin'] = 'Oikea marginaali';
$string['rightmargin_help'] = 'Tämä on PDF:n oikea marginaali millimetreinä.';
$string['save'] = 'Tallenna';
$string['saveandclose'] = 'Tallenna ja sulje';
$string['saveandcontinue'] = 'Tallenna ja jatka';
$string['savechangespreview'] = 'Tallenna muutokset ja esikatselu';
$string['savetemplate'] = 'Tallenna mallipohja';
$string['searchcohorts:desc'] = 'Kohortit haetaan seuraavien kenttien mukaan:<ul><li>Nimi</li><li>Henkilötunnus</li><li>Kuvaus</li></ul>';
$string['searchcourses:desc'] = 'Kurssit haetaan seuraavilta aloilta:<ul><li>Lyhyt nimi</li><li>Koko nimi</li><li>Henkilötunnus</li></ul>';
$string['select:logo'] = 'Valitse sivupohjan logo';
$string['select:logo:desc'] = 'Valitse mallipohjan logo.<br/>Tätä käytetään vain, kun kupongeille luodaan PDF-tiedosto.';
$string['select:logo_help'] = 'Valitse mallipohjan logo.<br/>Tätä käytetään vain, kun kupongeille luodaan PDF-tiedosto.';
$string['separatepdfs'] = 'Luo erilliset PDF-tiedostot';
$string['setprotection'] = 'Aseta suojaus';
$string['setprotection_help'] = 'Valitse toiminnot, jotka haluat estää käyttäjiä suorittamasta tätä varmennetta.';
$string['showform-amount'] = 'Haluan luoda mielivaltaisen määrän kuponkeja';
$string['showform-csv'] = 'Haluan luoda kuponkeja käyttämällä CSV:tä vastaanottajien kanssa';
$string['showform-manual'] = 'Haluan määrittää vastaanottajat manuaalisesti';
$string['showposxy'] = 'Näytä asema X ja Y';
$string['showposxy_desc'] = 'Tämä näyttää X- ja Y-sijainnin muokattaessa elementtiä, jolloin käyttäjä voi määrittää sijainnin tarkasti.

Tätä ei vaadita, jos aiot käyttää pelkästään vedä ja pudota -käyttöliittymää tähän tarkoitukseen.';
$string['signup:login'] = 'Minulla on jo tili ja haluan kirjautua';
$string['signup:success'] = 'Olet rekisteröitynyt ja sinut ohjataan nyt kirjautumissivulle.<br/>
Ole hyvä ja vahvista, että sinulle on myönnetty pääsy kurssille sisäänkirjautumisen jälkeen.';
$string['sourcecohort'] = 'Kohortista';
$string['sourcecourse'] = 'Kurssilta';
$string['sourceitem'] = 'Kohdasta';
$string['str:coursegroupings:add'] = 'Lisää kurssiryhmittely';
$string['str:inputhelp'] = 'Syötä saamasi kuponkikoodi alla olevaan kenttään, niin saat pääsyn kursseille.';
$string['str:mandatory'] = 'Pakollinen';
$string['str:optional'] = 'Valinnainen';
$string['str:request:add'] = 'Pyydä kuponkeja';
$string['str:request:adduser'] = 'Lisää käyttäjä';
$string['str:request:cohortcoupons'] = 'Pyydä kohorttikuponkeja';
$string['str:request:coursecoupons'] = 'Pyydä kurssikuponkeja';
$string['str:request:details'] = 'Pyyntöni yksityiskohdat';
$string['str:signuphelp'] = 'Käytä alla olevaa linkkiä uuden tilin luomiseen <i>kanssa</i> kuponkikoodi, jos sait sellaisen, mutta sinulla ei vielä ole aktiivista tiliä';
$string['success:coupon_used'] = 'Kuponki on lunastettu. Voit nyt käyttää kursseja.';
$string['success:template:delete'] = 'Malline poistettu';
$string['success:template:duplicate'] = 'Malline kopioitu';
$string['success:uploadimage'] = 'Uusi kuponkikuvasi on ladattu.';
$string['systemimage'] = 'Sivuston kuva: {$a}';
$string['tab:apidocs'] = 'API-dokumentaatio';
$string['tab:cleaner'] = 'Siivoa';
$string['tab:cpmycoupons'] = 'Omat kupongit';
$string['tab:downloadbatchlist'] = 'Eräarkistot';
$string['tab:errors'] = 'Virheilmoitukset';
$string['tab:listrequests'] = 'Pyyntöni';
$string['tab:maillog'] = 'Sähköpostiloki';
$string['tab:personalcoupons'] = 'Henkilökohtaiset kupongit';
$string['tab:report'] = 'Edistymiskertomus';
$string['tab:requests'] = 'Kuponkipyynnöt';
$string['tab:requestusers'] = 'Kuponkipyynnön käyttäjät';
$string['tab:unused'] = 'Käyttämättömät kupongit';
$string['tab:used'] = 'Käytetyt kupongit';
$string['tab:wzcoupongroupings'] = 'Hallitse kurssiryhmittelyjä';
$string['tab:wzcouponimage'] = 'Mallipohjan kuva';
$string['tab:wzcoupons'] = 'Luo kuponkeja';
$string['targetcohort'] = 'Kohortille';
$string['targetcourse'] = 'Kurssille';
$string['targetitem'] = 'Kohdalle';
$string['task:cleanup'] = 'Siivoa käyttämättömät vanhat kupongit';
$string['task:sendcoupons'] = 'Lähetä ajoitettuja kuponkeja';
$string['task:unenrolcohorts'] = 'Poista vanhentuneet kuponki-ilmoittautumiset kohorteista';
$string['tasksettings'] = 'Tehtävän asetukset';
$string['tasksettings_desc'] = '';
$string['template'] = 'Malline';
$string['templatename'] = 'Mallipohjan nimi';
$string['templatenameexists'] = 'Tuo mallinimi on tällä hetkellä käytössä, valitse toinen.';
$string['templates'] = 'Mallipohjat';
$string['templatesettings'] = 'Mallipohjan asetukset';
$string['text'] = 'Teksti';
$string['text_help'] = 'Tämä on teksti, joka näkyy PDF-tiedostossa.';
$string['textsettings'] = 'Tekstiasetukset';
$string['textsettings_desc'] = 'Täällä voit määrittää mukautettuja tekstejä näytetään eri velho näytöt kuponki generaattori';
$string['th:action'] = 'Toiminto(t)';
$string['th:batchid'] = 'Erä';
$string['th:handedoutto'] = 'Luovutettu henkilölle';
$string['edithandoutlastchanged'] = 'Muokkaa vastaanottajaa — Muokattu viimeksi: {$a}';
$string['th:handedouttolastmodified'] = 'Vastaanottajaa muutettu viimeksi';
$string['privacy:metadata:block_coupon:handedoutto'] = 'Vastaanottaja, jonka kupongin omistaja on merkinnyt kupongin luovutuksen yhteydessä.';
$string['th:claimedon'] = 'Lunastettu';
$string['th:cohorts'] = 'Kohortti';
$string['th:course'] = 'Kurssi';
$string['th:enrolperiod'] = 'Ilmoittautumisjakso';
$string['th:for_user_email'] = 'Suunniteltu';
$string['th:fullname'] = 'Koko nimi';
$string['th:groups'] = 'Ryhmä(t)';
$string['th:immediately'] = 'Heti';
$string['th:issend'] = 'Lähetetty?';
$string['th:owner'] = 'Omistaja';
$string['th:roleid'] = 'Rooli';
$string['th:senddate'] = 'Lähetyspäivä';
$string['th:submission_code'] = 'Tilauskoodi';
$string['th:tid'] = 'Kellonaika';
$string['th:timecreated'] = 'Luotu';
$string['th:usedby'] = 'Väittämä';
$string['timeafter'] = 'Luotu jälkeen';
$string['timebefore'] = 'Luotu ennen';
$string['topcenter'] = 'Keskusta';
$string['topleft'] = 'Ylhäällä vasemmalla';
$string['topright'] = 'Ylhäällä oikealla';
$string['type'] = 'Tyyppi';
$string['unlimited_access'] = 'rajoittamaton';
$string['uploadimage'] = 'Lataa kuva';
$string['uploadimagedesc'] = 'Tämä linkki vie sinut uudelle näytölle, jossa voit ladata kuvia.
tämä menetelmä on käytettävissä koko sivustossasi kaikille käyttäjille, jotka pystyvät luomaan varmenteen.';
$string['url:api_docs'] = 'API-dokumentti';
$string['url:couponsignup'] = 'Kirjautuminen kuponkikoodilla';
$string['url:generate_coupons'] = 'Luo kuponki';
$string['url:input_coupon'] = 'Syöttökuponki';
$string['url:managelogos'] = 'Hallitse kuponkikuvia';
$string['url:uploadimage'] = 'Vaihda kupongin kuva';
$string['url:view_reports'] = 'Tarkastele raportteja';
$string['url:view_unused_coupons'] = 'Näytä käyttämättömät kupongit';
$string['userconfig:allowselectenrolperiod'] = 'Salli ilmoittautumisajan valinta';
$string['userconfig:allowselectlogo'] = 'Salli kuponkilogon valinta';
$string['userconfig:allowselectqr'] = 'Salli valinta QR-koodin sisällyttämisestä';
$string['userconfig:allowselectrole'] = 'Mahdollistaa roolin valinnan';
$string['userconfig:allowselectseperatepdf'] = 'Salli kyky luoda erillisiä PDF-tiedostoja';
$string['userconfig:default'] = 'Oletusasetus';
$string['userconfig:renderqrcode:default'] = 'Ota QR-koodin oletusarvoisesti käyttöön';
$string['userconfig:seperatepdf:default'] = 'Ota käyttöön erillisten PDF-tiedostojen luominen oletuksena';
$string['userdateformat'] = 'Käyttäjäpäivämäärän muoto';
$string['userlanguage'] = 'Käytä käyttäjän asetuksia';
$string['userlanguage_help'] = 'Mallin kielen voi pakottaa ohittamaan käyttäjän kieliasetukset.';
$string['usetype'] = 'PDF-menetelmä';
$string['view:api:heading'] = 'Kuponki API';
$string['view:api:title'] = 'Kuponki API';
$string['view:api_docs:heading'] = 'Kuponki-API:n dokumentaatio';
$string['view:api_docs:title'] = 'Kuponki-API:n dokumentaatio';
$string['view:cleanup:heading'] = 'Puhtaat kupongit';
$string['view:cleanup:title'] = 'Puhtaat kupongit';
$string['view:coursegroupings:admin:heading'] = 'Hallitse kurssiryhmittelyjä';
$string['view:coursegroupings:admin:title'] = 'Kurssiryhmät';
$string['view:download:heading'] = 'Lataa kupongit';
$string['view:download:title'] = 'Lataa kuponkeja';
$string['view:downloadbatches:title'] = 'Ladattavat eräarkistot';
$string['view:errorreport:heading'] = 'Raportti - Kuponkivirheet';
$string['view:errorreport:title'] = 'Raportti - Kuponkivirheet';
$string['view:extendenrolment:heading'] = 'Kuponki: ilmoittautumislaajennukset';
$string['view:extendenrolment:title'] = 'Kuponki: ilmoittautumislaajennukset';
$string['view:extendenrolment_step1:heading'] = 'Laajenna ilmoittautumisia: valitse kurssi(t)';
$string['view:extendenrolment_step1:title'] = 'Laajenna ilmoittautumisia: valitse kurssi(t)';
$string['view:extendenrolment_step2:heading'] = 'Laajenna ilmoittautumisia: valitse käyttäjät';
$string['view:extendenrolment_step2:title'] = 'Laajenna ilmoittautumisia: valitse käyttäjät';
$string['view:extendenrolment_step3:heading'] = 'Laajenna ilmoittautumisia: vahvista';
$string['view:extendenrolment_step3:title'] = 'Laajenna ilmoittautumisia: vahvista';
$string['view:generate_coupon:heading'] = 'Luo kuponki';
$string['view:generate_coupon:title'] = 'Luo kuponki';
$string['view:generator:cohort:heading'] = 'Luo kohorttikuponkeja';
$string['view:generator:cohort:title'] = 'Luo kohorttikuponkeja';
$string['view:generator:course:heading'] = 'Luo kurssikuponkeja';
$string['view:generator:course:title'] = 'Luo kurssikuponkeja';
$string['view:generator:coursegroupings:heading'] = 'Luo kuponkeja kurssiryhmittelyyn (-ryhmiin)';
$string['view:generator:coursegroupings:title'] = 'coursegrouping kuponkigeneraattori';
$string['view:index.php:title'] = 'Kuponkigeneraattori';
$string['view:input_coupon:heading'] = 'Syötä kuponkikoodi';
$string['view:input_coupon:title'] = 'Syötä kuponkikoodi';
$string['view:mailtemplates'] = 'Sähköpostipohjat';
$string['view:reports-editlog:heading'] = 'Muokkaa lokia';
$string['view:reports-editlog:title'] = 'Muokkaa lokia';
$string['view:reports-maillog:heading'] = 'Sähköpostiloki';
$string['view:reports-maillog:title'] = 'Sähköpostiloki';
$string['view:reports-personal:heading'] = 'Raportti - Henkilökohtaiset kupongit';
$string['view:reports-personal:title'] = 'Raportti - Henkilökohtaiset kupongit';
$string['view:reports-unused:heading'] = 'Raportti - Käyttämättömät kupongit';
$string['view:reports-unused:title'] = 'Raportti - Käyttämättömät kupongit';
$string['view:reports-used:heading'] = 'Raportti - Käytetyt kupongit';
$string['view:reports-used:title'] = 'Raportti - Käytetyt kupongit';
$string['view:reports:heading'] = 'Raportti – kuponkeihin perustuva edistyminen';
$string['view:reports:title'] = 'Raportti – kuponkeihin perustuva edistyminen';
$string['view:request:heading'] = 'Pyydä kuponkeja';
$string['view:request:title'] = 'Pyydä kuponkeja';
$string['view:requests:admin:heading'] = 'Kuponkipyynnön hallinnointi';
$string['view:requests:admin:title'] = 'Kuponkipyynnön hallinnointi';
$string['view:selectcourses:heading'] = 'Valitse kurssi(t), johon ilmoittautua';
$string['view:selectcourses:title'] = 'Valitse kurssi(t)';
$string['view:uploadimage:heading'] = 'Lataa uusi kuponkitausta';
$string['view:uploadimage:title'] = 'Lataa kuponki tausta';
$string['view:userrequest:heading'] = 'Kuponkipyyntöni';
$string['view:userrequest:title'] = 'Kuponkipyyntöni';
$string['width'] = 'Leveys';
$string['width_help'] = 'PDF-tiedoston leveys millimetreinä. A4-arkin leveys on 210 mm ja Letter-arkin 216 mm.';
$string['with-names'] = 'Seuraavilla nimillä tai tunnisteilla';
$string['withselectedcoupons'] = 'Valituilla kuponkeilla';
