# Stub per PHPStan

PHPStan legge i sorgenti del tema **senza eseguire WordPress né i plugin**. Per sapere che cosa fanno le funzioni, le
classi e le costanti che il tema usa, ha bisogno delle loro dichiarazioni. Questa cartella contiene quelle che non
arrivano da altre parti. Il comando, dalla radice del tema, è:

```sh
composer run lint:phpstan
```

La configurazione è in [`phpstan.neon.dist`](../../phpstan.neon.dist): analizza tutti i file PHP del tema, esclusi codice di terzi,
file generati e strumenti. Il livello attuale è 6 e non si abbassa; i livelli 7 e 8 si valuteranno dopo i test di integrazione.
Chi vuole cambiare qualcosa solo sul proprio computer crea un `phpstan.neon` locale, ignorato da Git, che
PHPStan legge al posto di quello versionato.


## Da dove arrivano le dichiarazioni

| Origine | Che cosa fornisce |
|---|---|
| `php-stubs/wordpress-stubs` 7.1.2 e `szepeviktor/phpstan-wordpress` 2.0.4 (dipendenze di sviluppo) | Il core di WordPress, con i tipi di ritorno corretti delle sue funzioni, e le costanti di avvio come `ABSPATH` |
| **I file di questa cartella** | Costanti del tema calcolate a runtime, plugin richiesti, librerie incluse nel tema |


## I file

| File | Che cosa dichiara |
|---|---|
| [`theme-runtime-stubs.php`](theme-runtime-stubs.php) | `DIS_THEME_PATH` e `DIS_THEME_URL`, che `functions.php` definisce chiamando funzioni di WordPress. `DIS_THEME_PATH` è la radice reale del tema: con un valore vuoto PHPStan non troverebbe i file inclusi con `require_once` |
| [`polylang-stubs.php`](polylang-stubs.php) | Le funzioni `pll_*` e `PLL()` che il tema chiama, con le firme di Polylang 3.9.3 (`src/api.php`), e le sole proprietà di `PLL_Language` e `PLL_Frontend` che il tema usa per cambiare lingua nelle sitemap XML |
| [`third-party-stubs.php`](third-party-stubs.php) | ACF (`get_field()`, `update_field()`, `acf_add_local_field_group()`), la parte di CMB2 usata dal tema (`CMB2`, `CMB2_Boxes`, `CMB2_Options_Hookup`, `new_cmb2_box()`, `cmb2_get_option()`, `CMB2_VERSION`) e `tgmpa()` |


## Come vengono usati

- Sono elencati in `scanFiles` di [`phpstan.neon.dist`](../../phpstan.neon.dist): PHPStan li **legge** per conoscere i simboli, ma non li analizza.
- **Non sono mai caricati da WordPress.** Esistono solo per l'analisi statica.
- La cartella `tests/` è esclusa dall'analisi e da PHPCS: gli stub imitano codice di terzi e non seguono le regole del tema.
- Funzioni e classi sono protette da `function_exists()` e `class_exists()`, per non entrare in conflitto con quelle
  vere se un giorno venissero caricate insieme.


## Come aggiungere uno stub

1. Lanciare `composer run lint:phpstan`. Un simbolo mancante dà un errore come `function.notFound`,
   `class.notFound` o `constant.notFound`.
2. Capire da dove viene il simbolo:
   - dal **core di WordPress**: di norma è già negli stub; se manca, può dipendere dalla loro versione, non da qui;
   - una **costante del tema** definita con un'espressione non costante: `theme-runtime-stubs.php`;
   - una funzione di **Polylang**: `polylang-stubs.php`;
   - una funzione o una classe di **ACF, CMB2 o TGMPA**: `third-party-stubs.php`.
3. Prima di dichiararlo, controllare che esista davvero nel plugin o nella libreria: uno stub di un simbolo inesistente
   nasconde un errore vero.
4. Scrivere la dichiarazione **minima**, con i tipi **esatti** di parametri e ritorno, presi dal codice vero.
   PHPStan li usa per controllare il tema: un tipo approssimativo nasconde errori veri o ne crea di falsi.
5. Rilanciare `composer run lint:phpstan` e aggiornare la tabella di questo file.


## Regole

- Si dichiara **solo** ciò che il codice del tema chiama davvero.
- Non si aggiunge uno stub per far sparire un errore del codice del tema: lì si corregge il codice o il suo PHPDoc.
- Niente baseline e niente `ignoreErrors` generici. Le sole eccezioni ammesse sono le costanti dichiarate dinamiche in
  [`phpstan.neon.dist`](../../phpstan.neon.dist) e le annotazioni `@phpstan-ignore <identificatore> (motivo)` sulla singola riga,
  con il motivo scritto accanto.
- Quando si aggiornano ACF, Polylang o CMB2, controllare che le firme dichiarate qui siano ancora quelle vere. Il valore
  di `CMB2_VERSION` deve essere quello della libreria in `inc/vendor/CMB2/init.php`.
