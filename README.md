api-rest
========

A small REST framework on PHP (2013). Routing + JSON
envelope + PDO. Built to replace the procedural endpoints
in webpanel-core.

Layout
------
    public/index.php       front controller
    Router.php             verb+path -> handler
    Database.php           PDO wrapper
    controllers/User.php   example resource

Run (dev)
---------

    php -S localhost:8080 -t public

Endpoints
---------
    GET  /users
    GET  /users/{id}
    POST /users        {name, email}
