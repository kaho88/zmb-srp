# zmb-srp

`kaho88/zmb-srp` is a small SeAT SRP plugin that accepts zKillboard kill links such as:

```text
https://zkillboard.com/kill/136562938/
```

The plugin verifies requests through the zKillboard API, stores the request locally, and provides a simple approval queue with the states Pending, Approved, Rejected, Paid Out, and Pending Deletion.

## zKillboard API behavior

Requests are made with:

- `Accept-Encoding: gzip`
- `User-Agent: kaho88/zmb-srp SeAT plugin Maintainer: kaho88`

The verifier uses `https://zkillboard.com/api/killID/{kill_id}/`, caches responses for one hour, and does not call EVE's official killmail URL.

## Install

Install it into a SeAT 4 application as a normal local/package plugin, then run migrations:

```bash
php artisan migrate
```

Assign the `zmb-srp.request`, `zmb-srp.settle`, and optional `zmb-srp.delete` permissions in SeAT.
