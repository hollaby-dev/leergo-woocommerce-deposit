=== Leergo: Pfand & Bottle Deposit for WooCommerce ===
Contributors: hollabydev
Tags: pfand, bottle deposit, deposit return scheme, statiegeld, woocommerce
Requires at least: 7.0
Tested up to: 7.1
Requires PHP: 7.4
Stable tag: 0.1.0
License: GPL-2.0-or-later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

The legal deposit on cans and bottles in the cart, checkout, orders and e-mails, with each country's official amount and VAT.

== Description ==

Selling drinks in Germany, Austria, the Netherlands or another country with a deposit return scheme? The law sets the deposit on every can and bottle, and how it is taxed. Leergo adds it to your WooCommerce store.

* Choose the container of each product once: a can, a single-use plastic bottle, a reusable bottle and its crate. Leergo takes the amount from the official rules of the country, never a number you type.
* The deposit shows next to the price, then as its own line in the cart, the checkout (classic and block) and the order, taxed the way each country taxes it. Coupons never reduce it.
* Order e-mails show the deposit totals and the invoice note.
* Setup in three steps: the countries you sell to, your containers, activation. Nothing is charged before you activate, or in a country you did not tick.
* Preview the cart of any of your countries before you switch it on: deposit lines, VAT and total.
* The rules screen shows the amount, VAT, version and official source of each of your countries.
* Leergo finds the products that sell the deposit itself as an item, so customers never pay it twice.
* Local pickup charges the deposit of the pickup point's country.

Leergo covers the deposit schemes in force in 18 countries: Austria, Croatia, Denmark, Estonia, Finland, Germany, Hungary, Ireland, Latvia, Lithuania, Malta, the Netherlands, Norway, Poland, Portugal, Romania, Slovakia and Sweden, with the United Kingdom added for October 2027. Each scheme charges in its own currency: a store in euros charges the euro schemes, and the Danish, Hungarian, Norwegian, Polish, Romanian and Swedish schemes need a store in that currency.

The rules ship inside the plugin and are updated with it, with the source of each amount. Leergo sends nothing outside your site.

Admin screens in English and German. Compatible with High-Performance Order Storage (HPOS).

Official amounts and documentation on the Leergo site:

* Deposit amounts by country: https://hollaby.com/leergo/en/deposit-amounts/
* Germany (VerpackDG): https://hollaby.com/leergo/en/germany-deposit-return-scheme/
* Help (English): https://hollaby.com/leergo/en/help/ and Hilfe (Deutsch): https://hollaby.com/leergo/de/help/
* Add the deposit to your products: https://hollaby.com/leergo/en/help/add-deposit-to-products/

Each screen of the plugin has a "Help and documentation" link. An optional "Compliance information by Leergo" link in your store footer stays off until you tick it.

= Leergo Pro =

Leergo Pro is for stores with many drinks: it sets the containers of a whole catalogue in one go and checks every order. It will be sold on https://hollaby.com/leergo/ with e-mail support.

* Containers set in bulk by category, tag or SKU prefix, in plain words (cans, crates), with the pack size read in each title (6 for "6 x 0.33 l")
* New products of a category take its answer automatically
* Orders to check - paid orders where a drink has no deposit line, such as orders created in the admin
* Monthly CSV report of the containers sold and refunded, per country and container type
* Support by e-mail

== Installation ==

1. Install and activate WooCommerce, then install Leergo from Plugins > Add New and activate it.
2. Open WooCommerce > Leergo and tick the countries you sell to.
3. Set the container of each drink in the "Deposit" fields of its General tab (and of each variation).
4. Preview a cart, then activate: the deposit is charged from that moment.

== Frequently Asked Questions ==

= Do I type the deposit amounts? =

No. You choose the container of each product. The amount comes from the rules of the country, and plugin updates bring the new amounts when a country changes them.

= Which countries does it cover? =

The 18 countries listed above, and the United Kingdom from October 2027. You tick the countries you sell to; nothing is charged anywhere else.

= Is the deposit taxed? =

As each country taxes it. In Germany and Sweden it follows the VAT rate of the drink; in Austria it carries no VAT. The tax is exact to the cent on the deposit line.

= Do coupons reduce the deposit? =

No. The deposit is its own fee line, and coupons only apply to the products.

= I already charge the deposit with another plugin or a product. What happens? =

Switch the other deposit off before you activate Leergo, or customers pay it twice. Leergo lists the products whose title sells the deposit itself (such as "Pfand 0.25") and lets you take them off sale in one click.

= Does Leergo send data outside my site? =

No. The rules are inside the plugin; nothing is sent to us or to anyone else.

= What is not supported yet? =

Subscription renewals, product bundles from other extensions and multi-currency plugins are not handled: the deposit is not added there. A store whose currency differs from the country's scheme charges nothing in that country.

== Changelog ==

= 0.1.0 =
* First release on WordPress.org - the legal deposit as its own fee line in the cart and the checkout (classic and block), taxed per country, on the product page and in the order e-mails; setup in three steps, cart preview and rules screen.
