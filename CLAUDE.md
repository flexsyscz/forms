# CLAUDE.md

Knihovna `flexsyscz/forms`: pomocné třídy pro Nette Forms (styl Bootstrap 5 pro výchozí renderer, továrna formulářů, kontejner adresy, hodnotové objekty formulářů, parser data).

Společná pravidla knihoven (PHP verze, DressCode, CI, konvence, vydávání) jsou v nadřazeném `../CLAUDE.md`. Tady je jen to, co je specifické pro tento balíček.

## Prostředí

- Závislosti: `nette/application ^3.2` (jen kvůli `UI\Form` ve `FormFactory`), `nette/forms ^3.2` (3.2.0 už má `DateTimeControl` a `ColorPicker`), `nextras/dbal ^5.0` (jen kvůli zastaralému `FormValues::toDateTime()`, ve 3.0 odpadne). Dev: `nette/tester`, `phpstan/phpstan-nette` (PHPStan 2).
- Autoload: PSR-4 `Flexsyscz\Forms\` → `src/`, dev `Tests\Resources\` → `tests/Resources/`.
- Spodní hranice ověřené `--prefer-lowest` pod PHP 8.1 (2026-12-14). Starší `phpstan-nette` neodvodí typ `getValues(Třída::class)`, proto test předává objekt místo názvu třídy.

## Příkazy

```sh
./run-tests.sh           # PHPStan + testy na PHP 8.1–8.4
./check-cs.sh            # DressCode kontrola
./fix-cs.sh              # DressCode oprava

# testy na jedné verzi PHP
P="$(brew --prefix)/opt/php@8.1/bin/php"
"$P" vendor/bin/tester -p "$P" -C tests
```

## Struktura

- `src/Renderers/`: rozhraní `Renderer` (statické `make(Form)`) a `Bootstrap5`. Instance s volbami (`new Bootstrap5($options)`) je callable pro `onRender`, `make()` ji jen vytvoří. Volby přepisují libovolné wrappery `DefaultFormRenderer` po skupinách a pod `OptionButtonClass` třídy tlačítek (`primary`, `secondary`). Třídy prvků přidává přes `addClass()` (vlastní třídy zůstávají, opakované vykreslení nic nepřidá). Volby prvků `OptionButtonClass`, `OptionSwitch`.
- `src/FormFactory.php`: abstraktní továrna, `create(?callable $onRender)` vrací `Nette\Application\UI\Form` s handlerem `onRender` (výchozí je abstraktní metoda `onRender()`).
- `src/FormValues.php`: základní třída hodnotových objektů formulářů (dědí z ní `framework` i `datagrids`), zastaralé `toDateTime()` (deleguje na `DateTimeParser`, vrací Nextras `DateTimeImmutable`).
- `src/DateTimeParser.php`: `parse()` vrací nativní `\DateTimeImmutable`, výchozí formáty `!j. n. Y`, `!j. n. Y H:i`, `!j. n. Y H:i:s`, odmítá neexistující datum (`getLastErrors()`).
- `src/Traits/DynamicValues.php`: magické `__get/__set/__isset/__unset` nad soukromým `$_values` a `toArray()` (deklarované veřejné i dynamické hodnoty; `get_object_vars()` dynamické nevidí).
- `src/Traits/Address.php`: `addAddress($name, $countries, $translationPrefix)`, `@phpstan-require-extends Container`.
- `src/Controls/Address/`: `AddressContainer` (ulice, č. p., město, PSČ, volitelně stát; popisky a hlášky jsou překladové klíče `<prefix>.<prvek>.label|rules.required|rules.maxLength`) a `AddressValues` (přes `setMappedType()`).
- `tests/`: Nette Tester, `tests/Forms/*Test.php` s `TestCase` (`@testCase`), pomocné třídy v `tests/Resources/` (autoload-dev). Soubory `*.phpt` nepoužívat: DressCode ani PHPStan je neprocházejí.
- `dresscode-baseline.neon`: jediný záznam `naming.property` pro `DynamicValues::$_values`. Přejmenování by zahodilo hodnoty objektů uložených v session (filtr `datagrids`), proto až ve 3.0.

## Použití v jiných balíčcích

- `framework`: `^2.0` (lock na v2.0.2), `App\UI\Accessory\Forms\FormFactory` (dědí `FormFactory`, volá `Bootstrap5::make()`), `SignInFormValues extends FormValues`. Na třídách, které 2.1 přestala vypisovat (`has-danger`, `form-control-feedback`, `form-control-file`, `ul.error`), nic nezávisí.
- `datagrids`: `^2.0.1`, `FilterFormFactory` (používá `FormFactory`), `FilterFormValues extends FormValues` s traitem `DynamicValues`. Po vydání 2.1: v `FilterFormFactory::setDefaults()` použít `toArray()` místo `get_object_vars()`, které nedeklarované hodnoty filtru nevidí (spodní hranice `flexsyscz/forms ^2.1`).

## Stav projektu

- Aktuální verze je **v2.0.3** (tag na `release/2.0`, vydaná 2026-12-14). Tagy `v1.0`–`v1.0.3`, `v2.0`–`v2.0.3`. Větev `v1.0` je starší řada (v konvenci by to byla `release/1.0`, přejmenování zatím neodsouhlasené).
- Remoty `github-forms` a `gitlab-docker`.
- **2.1 rozpracovaná** na větvi `prepare-v2.1` (necommitováno): převod na DressCode a CI, PSR-4, `.gitattributes`, `LICENSE`, `readme.md`, `CHANGELOG.md`, opravy `Bootstrap5`, testy a nové API z plánu 3.0 v podobě bez rozbití BC. `CLAUDE.md` se commituje poprvé ve 2.1.
- Změny se dělají ve vlastní větvi a do `main` jdou přes pull request na GitHubu.

## Plán pro 3.0 (změny, které rozbijí zpětnou kompatibilitu)

Nové API je od 2.1, ve 3.0 se odstraní staré:

- Odstranit `FormValues::toDateTime()` a závislost `nextras/dbal` (náhrada `DateTimeParser::parse()`).
- `AddressContainer` mapovat na `AddressValues` ve výchozím stavu (dnes `setMappedType()` ručně).
- `Renderer`/`Bootstrap5`: zvážit odstranění statického `make()` a rozhraní `Renderer` ve prospěch instance.
- Přejmenovat `DynamicValues::$_values` (DressCode `naming.property`) a smazat `dresscode-baseline.neon`.
