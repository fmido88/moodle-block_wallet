# Display Wallet Balance #

[![Moodle Plugin CI](https://github.com/fmido88/moodle-block_wallet/actions/workflows/moodle-ci.yml/badge.svg)](https://github.com/fmido88/moodle-block_wallet/actions/workflows/moodle-ci.yml)

A block that works with the wallet enrolment plugin (enrol_wallet).
It shows the current user's wallet balance and the ways to charge a wallet.

## Features ##

For every logged in user (not for guests):

- The total balance, the main balance and the non-refundable balance, with details per category when there are category balances.
- A link to the wallet transactions, and links to balance transfer and the referral program when these are enabled in enrol_wallet.
- The manual refund policy set in enrol_wallet.

For users who can credit and debit other users (the `enrol/wallet:creditdebit` capability at site level, by default managers):

- The form to credit, debit or reset the balance of another user.
- Links to the coupon reports and to coupon creation and upload, according to the user's coupon capabilities.

For all other users, the top up options that are available on the site: value bundles, payment through a payment gateway,
coupons and the list of tellers. An option is only shown when it is set up in enrol_wallet.

## Requirements ##

- Moodle 5.0 to 5.3.
- [enrol_wallet](https://github.com/fmido88/moodle-enrol_wallet) 6.3.0 or later.

## Installing via uploaded ZIP file ##

1. Log in to your Moodle site as an admin and go to _Site administration >
   Plugins > Install plugins_.
2. Upload the ZIP file with the plugin code. You should only be prompted to add
   extra details if your plugin type is not automatically detected.
3. Check the plugin validation report and finish the installation.

## Installing manually ##

The plugin can be also installed by putting the contents of this directory to

    {your/moodle/dirroot}/blocks/wallet

On Moodle 5.1 or later the directory is `{your/moodle/dirroot}/public/blocks/wallet`.

Afterwards, log in to your Moodle site as an admin and go to _Site administration >
Notifications_ to complete the installation.

Alternatively, you can run

    $ php admin/cli/upgrade.php

to complete the installation from the command line.

## Settings ##

Each block has its own title setting (_Configure Wallet Balance block_ in editing mode). Leave it empty for the default title.
The block has no site settings. What it displays depends on these settings of enrol_wallet:

| enrol_wallet setting | Effect on the block |
|---|---|
| Wallet source | Where balances are kept (Moodle or WordPress). The coupon links are only shown with the Moodle wallet. |
| Currency | The currency shown next to the balance, and needed for topping up by payment. |
| Payment account | Needed for topping up by payment. |
| Allow coupons | Which coupon types are enabled. Topping up with a coupon needs a type that adds value to the wallet, such as fixed value coupons. No type is enabled by default. |
| Manual Refund Policy | If not empty, the user has to accept it before the top up options are displayed. |
| Teller men to be displayed | Lists these users as a way to top up. |
| Transfer to other user | Shows the transfer link. |
| Enable Referral Program | Shows the referral link. |

## Capabilities ##

| Capability | Meaning | Roles after installation |
|---|---|---|
| `block/wallet:addinstance` | Add the block to a page. | Manager, editing teacher |
| `block/wallet:myaddinstance` | Add the block to the Dashboard. | Manager, editing teacher |
| `block/wallet:view` | Defined by the block, but not checked by it at present. | Manager, editing teacher |

The permissions are copied from `moodle/site:manageblocks` at installation.
Who can see the block on a page is controlled by the usual block permissions of Moodle.

## How to use ##

1. Install and configure enrol_wallet, then install this block.
2. Open a course or your Dashboard and turn editing on.
3. Choose _Add a block_ and select _Wallet Balance_.
4. To show it to students in many places, add it from the site home page or a category and set where it appears in the block settings.
5. A student sees their balance. To top up with a coupon, accept the refund policy if it is shown, enter the code and press _Apply coupon_.
6. A manager charges a user by choosing the operation, the value and the user in the form, then submitting it.

## Privacy ##

The block does not store any personal data. Balances and transactions are stored by enrol_wallet.

## Running the tests ##

The tests need enrol_wallet installed, including its test generators. With PHPUnit and Behat initialised for your site:

    $ vendor/bin/phpunit --testsuite block_wallet_testsuite
    $ vendor/bin/behat --config {behat_dataroot}/behatrun/behat/behat.yml --tags=@block_wallet

## Related plugins ##

- [enrol_wallet](https://github.com/fmido88/moodle-enrol_wallet)
- [auth_wallet](https://github.com/fmido88/moodle-auth_wallet)
- [availability_wallet](https://github.com/fmido88/moodle-availability_wallet)
- [block_wallet](https://github.com/fmido88/moodle-block_wallet)

## License ##

2023 Mohammad Farouk <phun.for.physics@gmail.com>

This program is free software: you can redistribute it and/or modify it under
the terms of the GNU General Public License as published by the Free Software
Foundation, either version 3 of the License, or (at your option) any later
version.

This program is distributed in the hope that it will be useful, but WITHOUT ANY
WARRANTY; without even the implied warranty of MERCHANTABILITY or FITNESS FOR A
PARTICULAR PURPOSE.  See the GNU General Public License for more details.

You should have received a copy of the GNU General Public License along with
this program.  If not, see <https://www.gnu.org/licenses/>.
