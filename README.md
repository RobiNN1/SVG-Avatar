<h1 align="center">SVG avatar generator</h1>

<p align="center">Create a unique avatar for each user based on their name.</p>

<p align="center"><img src=".github/img/preview.svg" height="48" alt="Preview"></p>

![Visitor Badge](https://visitor-badge.laobi.icu/badge?page_id=RobiNN1.SVG-Avatar)

## Installation

```bash
composer require robinn/svg-avatar
```

## Usage

```php
use RobiNN\SVGAvatar\SVGAvatar;

$avatar = new SVGAvatar();

echo $avatar->name('RobiNN');
```

The avatar contains the first letter of the first and the last word, so `Róbert Kelčák` is displayed as `RK`.
The same name always has the same color.

> If you do not set a name, the user icon will be displayed.
> This can be useful for guests.

The object is converted to a string when it is printed. Use `(string) $avatar` to get the code into a variable.

## Methods

All methods can be chained.

```php
// Custom size, default is 48px.
$avatar->size(64);

// Display as a circle. It has no effect if the border radius is set.
$avatar->circle();

// Border radius.
$avatar->radius(10);

// CSS class.
$avatar->class('avatar');

// Custom background colors in the HEX format, one of them is selected by the name.
// By default, the background color is generated from the name.
$avatar->setColors(['#f44336', '#e91e63', '#9c27b0', '#673ab7', '#3f51b5', '#2196f3']);

// You can set the text color if needed. The default is 'auto' which sets '#fff' or '#000'.
$avatar->setColors(['#f44336', '#e91e63'], '#000');

// Custom text color with generated background colors.
$avatar->setColors([], '#fff');

// Minimum brightness of the generated color, between 0-100, default is 50. Doesn't work with custom background colors.
$avatar->brightness(80);

// Color uniqueness, between 1-10, default is 3. Doesn't work with custom background colors.
$avatar->uniqueness(7);

// Output as a base64 data URI that can be used in the src attribute.
$avatar->toBase64();
```

Other color formats, e.g. `red` or `rgb(0, 0, 0)`, can be used only with a custom text color.
Otherwise, `InvalidArgumentException` is thrown, because a readable text color cannot be calculated.

All values are escaped, so the name can come directly from the user.

### Image

```php
echo '<img src="'.$avatar->name('RobiNN')->toBase64().'" alt="RobiNN">';
```

### Multiple avatars

Settings are kept in the object, so you can set them once and only change the name:

```php
$avatar = new SVGAvatar()->size(32)->circle();

foreach ($users as $user) {
    echo $avatar->name($user);
}
```

## Requirements

- PHP >= 8.5
- mbstring extension
