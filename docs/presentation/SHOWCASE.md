<p align="center"><img src="images/banner-en.png" alt="HiTechCloud DNS Hosting for FOSSBilling"></p>

# HiTechCloud DNS Hosting for FOSSBilling: showcase

**English** · [Tiếng Việt](SHOWCASE.vi.md) · [Back to README](../../README.md)

A FOSSBilling product type that delivers HiTechCloud DNS Hosting on activation.

Download: [PowerPoint](hitechcloud-fossbilling-dns-en.pptx) · [PDF](hitechcloud-fossbilling-dns-en.pdf)

## Managed DNS as a product you can invoice

| Before | With this project |
| --- | --- |
| DNS plans are activated by hand after each payment | Activation places the order and pays it from your credit |
| A failed payment can turn into a second order | A retry pays the open invoice again, it never orders twice |
| Customers ask support to add each record | The client area shows live data of the service from the User API |

## What the FOSSBilling module does

<img src="images/features-en.png" alt="Order on activation; Zone list; Renewal; Product import; Explicit suspension; Cancel and delete">

## From paid invoice to a working DNS service

<img src="images/flow-en.png" alt="Order activated → Order sent → Credit payment → DNS ready">

## Inside the FOSSBilling module

| Part | What it does |
| --- | --- |
| Service.php | Product type class, built on BaseService of the core |
| Api/Admin.php | Test connection, product import, service info, actions, change package |
| Api/Client.php | Service info and actions; a client reaches only their own orders |
| templates/ | Twig pages for settings, product configuration, admin and client areas |
| manifest.json | Extension name, version and requirements |

## Install on FOSSBilling

1. Extract the release zip into modules/
2. Activate HiTechCloud DNS Hosting in Extensions
3. Set OTE sandbox, token and markup, then Test connection
4. Import products, review them and enable what you sell

```bash
cd /path/to/fossbilling
unzip hitechcloud-fossbilling-dns-vX.Y.Z.zip \
  -d modules/

# Admin > Extensions > activate
#   HiTechCloud DNS Hosting
# module settings: OTE sandbox, token, markup
# Test connection, then Import products
```

## Check these before you sell

- **Not installed in FOSSBilling yet.** Its API calls ran on OTE. The Cloud Server module, generated from the same core, was tested on FOSSBilling 0.8.9
- **Requirements.** FOSSBilling 0.8.x, PHP 8.3+, a HiTechCloud account with a personal token and enough credit
- **Package change through the API.** FOSSBilling has no upgrade hook: call the admin API method change_package of this module
- **No suspend in the API.** The HiTechCloud service keeps running and stays billed to you, even when FOSSBilling shows it as suspended

## Deck preview

[<img src="images/deck-en.png" alt="Deck preview">](hitechcloud-fossbilling-dns-en.pdf)
