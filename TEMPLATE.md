# Using this template

This repository is the winplaybox-npm template for **PHP / Packagist** packages. Create a new repository from it under the `winplaybox-npm` organization:

```sh
gh repo create winplaybox-npm/<repo> --public --template winplaybox-npm/template-php-composer
```

The publish workflow does nothing in the template itself. It only runs once the repository is created from the template.

## Checklist

1. Check the package name is free: `curl -s -o /dev/null -w "%{http_code}" https://repo.packagist.org/p2/winplaybox/<name>.json` must print 404.
2. Replace every `my-package` / `MyPackage` placeholder: `grep -rn "my-package\|MyPackage" .`
   Files: `composer.json`, `README.md`, `src/`, `tests/` (namespace `Winplaybox\MyPackage`).
3. Write the README description, usage and API sections, and the first `CHANGELOG.md` entry.
4. Replace the example code and tests with the real package.
5. Enable vulnerability alerts and private vulnerability reporting:
   `gh api -X PUT repos/winplaybox-npm/<repo>/vulnerability-alerts` and
   `gh api -X PUT repos/winplaybox-npm/<repo>/private-vulnerability-reporting`
6. Set the repo description, topics and homepage (the registry page).
1. Push `main`, then submit `https://github.com/winplaybox-npm/<repo>` on packagist.org/packages/submit as user `winplaybox`.
2. Add the Packagist webhook to the repo (Settings → Webhooks → `https://packagist.org/api/github?username=winplaybox`, content type JSON, secret = the Packagist API token) so new tags update automatically.
3. Push the tag `v0.1.0`.
Delete this file once the checklist is done.
