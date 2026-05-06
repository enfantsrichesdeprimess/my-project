# Collect

Small immutable collection wrapper for array operations.

## Install

```bash
composer require enfantsrichesdeprimess/my-project
```

## Example

```php
use Practice\Collect\Collect;

$names = Collect::make(["Ann", "Bob", "Kate"])
    ->filter()
    ->implode(", ");
```
