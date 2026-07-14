# Module 7A: Hello Route
## GitHub Repo: 
https://github.com/keani-julian/module7a-helloroute

## What is Laravel and why is it useful for developers?

Laravel is a web application framework for PHP. It comes with the pieces most web apps need already built (e.g. routing, database access, authentication, and templating) so developers can actually focus on their app while automating most of the redundant tasks.

In this assignment the payoff was obvious, having a working URL took three lines of code and no extra configuration.

## What does the /greet/{name} route do?

The `{name}` part of the URL is a route parameter, allows whatever the
user types in that segment to get passed into the route's function as the `$name` variable,
and `ucfirst()` capitalizes its first letter before it is returned in the greeting, which means one route definition handles any name: `/greet/river` returns "Hello, River!" and `/greet/luna` returns "Hello, Luna!".

## Why is it important to use Git and GitHub in software projects?

Git keeps a history of every change, so I can see what I did and roll back to a working version when something breaks instead of losing the work. GitHub stores that history off my work and my machine, which is both a backup and the way projects get shared across teams. Team members can also pull the code, work on branches, and review each other's changes before they get merged.
