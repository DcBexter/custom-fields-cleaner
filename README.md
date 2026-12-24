<h1 align="center">Custom Fields Cleaner</h1>

<p align="center">
<a href="../../releases/latest"><img src="https://img.shields.io/github/v/release/DcBexter/custom-fields-cleaner?label=Version" alt="Version"></a>
<a href="../../actions/workflows/ci.yml"><img src="https://img.shields.io/github/actions/workflow/status/DcBexter/custom-fields-cleaner/ci.yml?branch=master&amp;label=Build" alt="Build"></a>
<a href="../../actions/workflows/codeql.yml"><img src="https://img.shields.io/github/actions/workflow/status/DcBexter/custom-fields-cleaner/codeql.yml?branch=master&amp;label=Security" alt="Security"></a>
<a href="../../releases"><img src="https://img.shields.io/github/downloads/DcBexter/custom-fields-cleaner/total?label=Downloads" alt="Downloads"></a>
<a href="https://ko-fi.com/DcBexter"><img src="https://img.shields.io/badge/Ko--fi-support-FF5E5B?logo=kofi&amp;logoColor=white" alt="Ko-fi"></a>
</p>

<p align="center"><b>WordPress plugin that removes empty and orphaned custom fields</b><br>
Works with or without ACF</p>

It shows what it found first and deletes only after you confirm.

## Install

1. Download [custom-fields-cleaner.zip](https://github.com/DcBexter/custom-fields-cleaner/releases/latest/download/custom-fields-cleaner.zip).
2. In WordPress, open **Plugins → Add Plugin → Upload Plugin**, choose the file and activate the plugin.

New versions then appear under **Dashboard → Updates**, like those of any other plugin. **View details** shows what is new. If you have version 1.5.1 or older, install the current one by hand once.

## How to use it

**Back up your database first.** Deleted fields cannot be restored.

1. Open **Tools → Custom Fields Cleaner** as an administrator.
2. Enter the beginning of the field names, at least 3 characters, for example `CF_`.
3. Choose what to look for and click **Check**:
   - **Empty only:** fields without any content. A `0` or a space counts as content.
   - **Orphans only:** fields whose post no longer exists, even if they have content.
   - **Clean all:** both.
4. Look through the list, type `clean` and click **Clean**.

## Good to know

- **Requirements:** WordPress 7.1 and PHP 8.2 or newer.
- **ACF:** ACF also stores a field such as `_CF_title` for `CF_title`. To remove these, run it again with `_CF_`.
- **Multisite:** only the current site is cleaned.
- Nothing is ever deleted automatically.

---

[MIT License](LICENSE.txt) · [Changes](https://github.com/DcBexter/custom-fields-cleaner/releases) · [Report a problem](https://github.com/DcBexter/custom-fields-cleaner/issues) · [For developers](https://github.com/DcBexter/custom-fields-cleaner/blob/master/CONTRIBUTING.md) · [More software](https://dcbexter.github.io/en/)
