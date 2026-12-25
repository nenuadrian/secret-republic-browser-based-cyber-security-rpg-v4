# Contributing to Secret Republic

Thanks for having a look! Pull requests are welcome, whether they fix a bug, improve the docs, translate a
page or add a mission.

The [known issues](https://nenuadrian.github.io/secret-republic-browser-based-cyber-security-rpg-v4/development/known-issues/)
are the place to find a first one. Each names the file to change, such as the daily streak that stays at 1
or the rewards that can be claimed twice, and a pull request that fixes one also takes it off that page.
Missions are built in the
[mission designer](https://nenuadrian.github.io/secret-republic-browser-based-cyber-security-rpg-v4/admin/mission-designer/)
and ship as rows of `fuel/app/db.sql`.

## Set it up

```bash
git clone https://github.com/nenuadrian/secret-republic-browser-based-cyber-security-rpg-v4.git
cd secret-republic-browser-based-cyber-security-rpg-v4
composer install
FUEL_ENV=development docker compose up -d --build --wait
```

The game is then at http://localhost:8080, where the first page creates your admin account, and
`FUEL_ENV=development` shows errors in full. [Architecture](https://nenuadrian.github.io/secret-republic-browser-based-cyber-security-rpg-v4/development/architecture/) says where
things are in the code.

## Open the pull request

1. Fork the repository and create a branch.
2. Run `composer lint && composer test`, and for a change to a page or the database also the
   [smoke test](https://nenuadrian.github.io/secret-republic-browser-based-cyber-security-rpg-v4/development/testing/#end-to-end-smoke-test).
3. Open the pull request against `master`, and say what changed and how you tried it.

The [guidelines](https://nenuadrian.github.io/secret-republic-browser-based-cyber-security-rpg-v4/development/contributing/#guidelines) cover the version of PHP, the code style and the
database file. The code is under the [MIT license](LICENSE), and your contribution goes out under it too.
