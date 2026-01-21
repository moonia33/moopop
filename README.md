# mooPop (moopop)

Popup kontaktų forma PrestaShop 8.1+ / 9.x projektui.

- **Modulio pavadinimas**: mooPop
- **Techninis pavadinimas**: `moopop`
- **Autorius**: moonia
- **Versija**: 1.0.0

## Funkcionalumas

- Mygtukas atidaro Bootstrap 5 modalą su kontaktų forma.
- Laukai:
  - Vardas
  - El. paštas (**privalomas**)
  - Telefonas
  - Žinutė (**privaloma**)
  - GDPR sutikimas (**privalomas**)
- Anti-spam:
  - Paprastas **honeypot** laukas `website` (paslėptas CSS).
- Laiškas siunčiamas į el. paštą iš PrestaShop nustatymų:
  - `PS_SHOP_EMAIL` (gavėjas)
  - `PS_SHOP_NAME` (gavėjo vardas)
- Laiške įdedamas kontekstas:
  - **Siųsta iš:** (`source_label`)
  - **URL:** (`source_url`)
- `Reply-To` nustatomas į kliento el. paštą, kad galėtum patogiai atsakyti.

## Įdiegimas

1. Įkelk modulį į `modules/moopop`.
2. Back Office:
   - **Modules > Module Manager**
   - Susirask `mooPop` ir **Install**.
3. Jei naudojamas cache/CCC – išvalyk cache.

## Hook’ai

Modulis specialiai neįdeda mygtuko ir modalo automatiškai į temą (kad valdytum vietą pats).

Modulis sukuria 2 custom hook’us:

- `displayMooPopButton` (mygtukas)
- `displayMooPopModal` (modal HTML)

### 1) Mygtukas (`displayMooPopButton`)

Įterpk ten, kur nori matyti mygtuką (prekės puslapyje, kategorijoje, aprašyme, prie pasirinktų prekių ir pan.):

```smarty
{hook h='displayMooPopButton'
  label='Užklausa'
  source_label=$page.meta.title
  source_url=$urls.current_url
}
```

Produktui:

```smarty
{hook h='displayMooPopButton'
  label='Paklausti dėl prekės'
  source_label=$product.name
  source_url=$product.url
}
```

Kategorijai:

```smarty
{hook h='displayMooPopButton'
  label='Paklausti'
  source_label=$category.name
  source_url=$urls.current_url
}
```

Parametrai:
- `label` – mygtuko tekstas (nebūtinas, default: `Contact`)
- `source_label` – tekstas „Siųsta iš:“ (nebūtinas)
- `source_url` – puslapio URL (nebūtinas)

### 2) Modalas (`displayMooPopModal`)

Modalą įdėk **vieną kartą per puslapį** (pvz. bendrame footer arba prieš `</body>`):

```smarty
{hook h='displayMooPopModal'}
```

## Kaip veikia siuntimas

- JS siunčia formą į:
  - `module/moopop/ajax`
- Validacija:
  - token
  - el. paštas
  - žinutė
  - GDPR
  - honeypot
- Laiškas siunčiamas per `Mail::Send()` su modulio šablonais:
  - `modules/moopop/mails/lt/moopop_contact.(html|txt)`
  - `modules/moopop/mails/en/moopop_contact.(html|txt)`

## Turnstile (vėliau)

Šiuo metu naudojamas honeypot. Cloudflare Turnstile integraciją galima pridėti vėliau (papildomas `cf-turnstile-response` laukas + server-side verifikacija).

## Failai

- `moopop.php` – modulio klasė ir hook’ai
- `controllers/front/ajax.php` – AJAX kontroleris
- `views/templates/hook/button.tpl` – mygtukas
- `views/templates/hook/modal.tpl` – modal + forma
- `views/js/moopop.js` – modal atidarymas + AJAX submit
- `views/css/moopop.css` – honeypot paslėpimas
- `mails/*/moopop_contact.*` – laiškų šablonai
