---
icon: lucide/package-plus
---

# Install

It is up to the site administrator to choose which server and DB they wish to use. We based the project on mariadb with the default PHP server.

!!! warning "PHP Security"

	We do not recommend deploying PHP to a production environment due to security concerns such as PHP2SHELL which you can read about [here](https://www.php2shell.com/)

If you intend to use a database that does not rely on mysql you will most certainly need to adapt the request in order to work with the system you chose. Database related settings such as host, user and password can be configured in `src/config.php`. The database can be configured using the dump provided in `db/database.sql` if you are using mariadb it would look something like this:

``` sh
mariadb -u root -p pendu < db/database.sql
```


### Nix

if you are using `nix` and have [flakes](https://wiki.nixos.org/wiki/Flakes) enabled you can use the following to start the app and docs respectively

| Command | Local server |
| --- | --- |
| `nix run` | PHP game at <http://127.0.0.1:8000> |
| `nix run .#docs` | Zensical docs with live reload at <http://127.0.0.1:8001> |

The game uses the MariaDB connection in `src/config.php` and expects the `pendu` database described above. The docs can run independently.

