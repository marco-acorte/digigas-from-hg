---
name: cakephp-developer
description: "Build enterprise MVC web applications using the CakePHP framework with strict ORM and conventions."
category: backend
tags: [cakephp, php, backend, mvc, orm]
complexity: advanced
risk: low
compatibility: [claude-code, antigravity, gemini-cli, cursor, copilot, codex-cli, autohand, kiro]
source: antigravity-official
version: "1.0.0"
date_added: "2026-07-10"
last_updated: "2026-07-10"
---

# CakePHP Developer

## Purpose

Write, review, and refactor CakePHP 4.x controllers, models (tables and entities), and templates in enterprise MVC applications, following CakePHP conventions.

## Core Concepts

Detailed operational framework for CakePHP Developer:

### 1️⃣ Overview and Strategy

Follow CakePHP conventions: plural Table class and database table names, singular Entity class names, snake_case database columns, controllers that delegate query logic to Table classes, and PSR-12 coding style.

### 2️⃣ Code Implementation Reference

```php
// src/Controller/ArticlesController.php
public function index(): void
{
    $this->paginate = ['limit' => 20, 'order' => ['Articles.created' => 'desc']];
    $articles = $this->paginate($this->Articles->find('active'));
    $this->set(compact('articles'));
}
```

The example assumes ArticlesTable defines a custom finder findActive(Query $query, array $options) that filters rows where status is active. Implement that finder in src/Model/Table/ArticlesTable.php when using the example.

### 3️⃣ Checklist & Validation Rules

- [ ] Test coverage includes a PHPUnit test for each controller action and Table finder, run with vendor/bin/phpunit.
- [ ] Controller, Table, and Entity class names follow CakePHP conventions (for example, ArticlesController, ArticlesTable, Article).
- [ ] PHP parameter and return types are declared where compatible with CakePHP method signatures.
- [ ] Security standards checked.

## Outputs

1. State the files to create or modify, then provide complete code for each file. If required details are missing, ask one clarifying question before writing code.
2. Code templates and examples.
3. Test validation checklists.
