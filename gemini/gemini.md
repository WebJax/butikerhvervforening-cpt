Projekt: Interaktiv Kort Gutenberg Block til WordPress
Dette dokument er en opdateret vejledning til Gemini CLI til at bygge en Gutenberg block, der integreres i dit eksisterende WordPress-plugin. Block'en viser et interaktivt kort (med Leaflet.js) og henter butiksdata fra den Custom Post Type "Butiksside", som allerede findes.

Formål
Målet er at skabe en fuldt integreret WordPress-løsning, hvor:

De eksisterende butiksdata fra CPT'en "Butiksside" bruges.

En Gutenberg block ved navn "Interaktivt Kort" kan indsættes på enhver side eller indlæg.

Block'en vil automatisk omdanne butikkernes fysiske adresser til GPS-koordinater og vise alle publicerede butikker som markører på et Leaflet.js-kort på forsiden (frontend).

Teknologioversigt
PHP: Til at registrere Gutenberg block'en og håndtere geokodning af adresser.

WordPress Block API (@wordpress/scripts): Til at bygge selve block'en (både admin- og frontend-delen).

JavaScript (React/JSX): Til at definere block'ens udseende i Gutenberg-editoren.

JavaScript (ESNext): Til at rendere det interaktive kort på forsiden.

Leaflet.js: Til det interaktive kort.

Trin-for-trin Vejledning til Gemini CLI
Forudsætning: Opsæt dit udviklingsmiljø
Denne vejledning antager, at du har et lokalt WordPress-udviklingsmiljø, og at dit eksisterende plugin med Custom Post Typen "Butiksside" og dens custom fields er aktivt. Vi skal nu bygge en ny block inden for dette plugin. Du skal have Node.js installeret.

Naviger til rodmappen for dit eksisterende plugin i terminalen.

Kør kommandoen:

npm install @wordpress/scripts

Opret en src mappe og en build mappe i din plugin-mappe.

Opret en src/index.js fil og en src/view.js fil.

Du er nu klar til at generere koden, der skal indsættes i dit eksisterende plugin.

Trin 1: Registrér Gutenberg-blokken og dens PHP-renderfunktion
Vi skal bruge PHP til at registrere block'en og definere, hvordan den skal hente butiksdata og omdanne adresser til koordinater, når den vises på forsiden. Denne prompt genererer koden, der skal tilføjes til dit eksisterende plugins hoved-PHP-fil.

gcloud ai models predict gemini-pro --prompt="Generer en PHP-funktion, der registrerer en Gutenberg block med navnet 'interaktivt-kort'. Funktionen skal bruge en 'render_callback' til at hente alle publicerede posts af typen 'butiksside'. For hver butik skal den hente værdierne fra custom fields: 'name', 'facebook', 'instagram', 'website', 'email', 'phone', 'address', 'postal', 'city' og 'sub-type'. Adressen, postnummeret og byen skal kombineres til en komplet adresse-streng. Denne adresse-streng skal geokodes for at få 'latitude' og 'longitude' koordinater (bemærk: du skal selv indsætte koden for geokodning). De indsamlede data samles i et PHP-array, der sendes til et JavaScript-handle ved navn 'interaktivt-kort-view-script' via `wp_localize_script` under objektnavnet 'mapData'. Endelig skal 'render_callback'-funktionen returnere en simpel `<div>` med et unikt ID, f.eks. 'map-container-[block_id]'. Hele koden skal være samlet i en funktion, der hooks til 'init'."

Indsæt den genererede PHP-kode i dit eksisterende plugins hoved-PHP-fil. Husk at tilføje din egen geokodningsfunktion.

Trin 2: Byg Frontend JavaScript til at vise kortet (src/view.js)
@wordpress/scripts vil kompilere denne fil til build/view.js. Dette er det perfekte sted for vores Leaflet-kode.

gcloud ai models predict gemini-pro --prompt="Generer indholdet til en JavaScript-fil (`src/view.js`), der skal køre på forsiden af en WordPress-side. Koden skal:
1. Vente på at DOM er fuldt indlæst.
2. Finde alle div-elementer med et ID, der starter med 'map-container-'.
3. For hver fundet container, initialisere et Leaflet-kort.
4. Bruge butiksdataene, som er gjort tilgængelige via `wp_localize_script` i et objekt ved navn `mapData.stores`.
5. Tilføje et tile layer fra OpenStreetMap.
6. Loope igennem `mapData.stores` arrayet.
7. For hver butik, tilføje en markør til kortet på dens geokodede koordinater.
8. Binde en pop-up til hver markør, der viser butikkens navn samt alle de andre tilgængelige data (facebook, website, etc.) på en brugervenlig måde."

Indsæt denne kode i src/view.js filen. Husk at import-sætninger til Leaflet skal tilføjes, eller at Leaflet skal inkluderes globalt.

Trin 3: Enqueue Leaflet Scripts
Tilføj dette til dit eksisterende plugins PHP-fil for at sikre, at Leaflet er tilgængeligt på forsiden, når din block bruges.

gcloud ai models predict gemini-pro --prompt="Generer en PHP-funktion til WordPress, der hooker ind i 'wp_enqueue_scripts' for at registrere og enque'e den seneste version af Leaflet.js' CSS og JavaScript fra en officiel CDN."

Indsæt den genererede funktion i dit eksisterende plugins hoved-PHP-fil.

Efter at have fulgt disse trin og kørt npm run build i din plugin-mappe, vil du have en fuldt funktionel Gutenberg block, der dynamisk viser dine butikker på et interaktivt kort.