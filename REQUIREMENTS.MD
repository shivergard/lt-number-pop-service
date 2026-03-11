**Testa uzdevums** 

Prognozējams izpildes laiks līdz 8 stundām, ja pildīt papildus prasības. 

Jāimplimentē serviss, kas konvertē skaitļus tekstuālā formā. Skaitļi jāglabā rindā, kas  implementē LIFO (last in first out) principu. Serviss jāsatur sekojoši API endpoint 

∙ Skaitļu pievienošanas endpoint – tiek padots skaitlis, kas ielikts rindā ∙ Skaitļu saņemšanas endpoint – tiek atgriezts skaitlis no rindas **teksta formātā angļu  valodā**. Ja rinda ir tukša, jāatgriež paziņojums ka rinda ir tukša 

**Prasības** 

1\. Serviss jākomunicē ar klientu, izmantojot REST API 

2\. Rinda skaitļu glabāšanai jāimplementē pēc LIFO (last in first out) principa. 3\. Atļauti tikai skaitļi \>= 0, pārējām ievadēm jāatgriež kļūdas ziņojums.  

4\. Skaitļu saņemšanas endpoint jāatgriež datus angļu valodā (var izmantot ārējas  bibliotēkas). 

5\. Rindas glabāšanai var izmantot jebkuru ērtāko veidu – session, file, db, cits. 

6\. Servisa izveidošanai jāizmanto Symfony/Laravel/Yii2 vai cits framework pēc jūsu  izvēles 

7\. Visas ārējas bibliotēkas jābūt instalējamas ar composer 

8\. Projekts jānopublicē github.com un jāatsūta links. 

**Papildus prasības** 

1\. Skaitļu saņemšanas endpoint jāpapildina ar iespēju atgriezt datus latviešu valodā.  Konvertēšanas kods jāuzraksta pašam. 

2\. Serviss jābūt palaižams Dockerī 

3\. Jāizveido README fails ar servisa izmantošanas īso dokumentāciju. Ja serviss iet ar  Docker, tad ari instrukcija kā palaist docker container 

**Servisa izmantošanas piemērs**

| Endpoint  | Ievade  | Izvade |
| ----- | :---- | :---- |
| Endpoint 1 – ieliekam skaitļi  | 1  | \<Apstiprinājuma ziņojums\> |
| Endpoint 1 – ieliekam skaitļi  | 2  | \<Apstiprinājuma ziņojums\> |
| Endpoint 1 – ieliekam skaitļi  | 3  | \<Apstiprinājuma ziņojums\> |
| Endpoint 1 – ieliekam skaitļi  | 4  | \<Apstiprinājuma ziņojums\> |
| Endpoint 1 – ieliekam skaitļi  | 5  | \<Apstiprinājuma ziņojums\> |
| Endpoint 2 – saņemam skaitļi  | \<nav\>  | Five |
| Endpoint 2 – saņemam skaitļi  | \<nav\>  | Four |
| Endpoint 2 – saņemam skaitļi  | \<nav\>  | Three |
| Endpoint 2 – saņemam skaitļi  | \<nav\>  | Two |
| Endpoint 2 – saņemam skaitļi  | \<nav\>  | One |
| Endpoint 2 – saņemam skaitļi  | \<nav\>  | \<Tukšas rindas ziņojums\> |

