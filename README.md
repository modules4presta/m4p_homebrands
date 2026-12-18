# Home Producers for PrestaShop 8 & 9

**A slowly scrolling strip of producer logos on the home page that shows the brands the shop carries and leads to the full producer list.**

> **Meta description (155 chars):** PrestaShop home page strip of producer logos with a link to the producer list; pauses on hover and focus, still with reduced motion. Free, MIT.

---

## Why producers on the home page matter for your store

Buyers often look for a brand before a product. When the home page does not show which producers
the shop carries, a buyer who looks for one has to search or leaves for a shop that shows it.

A strip of logos built from the brands already in the catalogue shows the range at a glance and stays
current without editing.

- **The range at a glance** – the logos of active producers in one strip
- **Always current** – read from **Catalog → Brands & Suppliers**
- **Calm motion** – it stops on hover and focus, and does not move with reduced motion

## What the module does

The module adds a strip to `displayHome` with the ticked producers in alphabetical order: the logo,
or the name when a producer has no logo, under an optional title and link to the producer list.

### Key features

- **Producers** – the active brands, alphabetically, with their logo from **Catalog → Brands & Suppliers**; a producer without a logo shows its name
- **Choice of producers** – each producer is ticked or unticked in the settings; a new producer shows until it is unticked
- **Heading per language** – the section title and the link text to all producers, each optional
- **Motion** – the strip moves at the chosen speed (slow, normal, fast) or stands still; mouse hover and keyboard focus ease it to a stop, and focus brings the logo out of the faded edge
- **Calm by default** – it stands still off-screen; with reduced motion it does not move and scrolls by hand
- **Base layout and motion** – `views/css/front.css` and `views/js/front.js`, loaded on the home page only

### Hidden parts, uninstalling

Without a ticked producer the section is hidden; an empty title or link text hides that part. Uninstalling
the module deletes its settings; producers and logos are not touched.

## Compatibility

| | |
|---|---|
| PrestaShop | 8.0 – 9.x |
| PHP | 7.4+ |
| Requirements | none |
| Multistore | The setting is saved in the shop context of the back office |
| Themes | Works with any theme – a template, a base layout and the motion script ship in the module; style the `.m4p-brands__*` classes to match the theme |

The module performs no core overrides and adds no database tables; its settings are rows in
`configuration` (`M4P_HOMEBRANDS_*`).

## Installation

1. Upload and install the module from **Modules → Module Manager**.
2. Add logos to the producers in **Catalog → Brands & Suppliers**.
3. In **Design → Positions → displayHome** place the module where the strip belongs.

## Configuration options

The page opens with the module state: whether the section shows on the home page, how many producers are in the
strip and how many of them have a logo. **Producers** holds the list of producers and the strip speed; **Heading**
the section title and the link text.

| Setting | Description |
|---|---|
| **Shown producers** | All active producers, alphabetically; an unticked producer leaves the strip. |
| **Speed** | Slow, normal (default), fast, or still and scrolled by hand. |
| **Title, link text** | Per language; empty hides the title or the link. |

## Frequently asked questions

**Where do the logos come from?**
From the producer images in **Catalog → Brands & Suppliers**; a producer without one shows its name.

**Can visitors stop the strip?**
Yes. Hover or keyboard focus stops it, and with reduced motion set in the system it does not move at all.

**Can I undo the installation?**
Yes. Uninstalling deletes the module settings; producers and their logos stay.

---

**Keywords:** PrestaShop brand logos, manufacturer carousel, logo marquee, brand strip, PrestaShop home page module

## License

MIT – see [LICENSE](LICENSE). Free to use commercially, fork and modify; keep the copyright notice.

## Contributing

Bug reports and pull requests are welcome – see [CONTRIBUTING.md](CONTRIBUTING.md). For security
issues, follow [SECURITY.md](SECURITY.md) instead of opening a public issue.

---

Built by [Nice Code](https://nice-code.com/pl/produkty/sklep-b2b-prestashop) – we build and maintain PrestaShop stores.

© Nice Code sp. z o.o. (Modules4Presta) – released under the MIT license.
