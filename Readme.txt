Changes for 4.0 : 

get_capabilities() signature has changed to context::get_capabilities(string $sort = self::DEFAULT_CAPABILITY_SORT)

=============== 2026021500 (X.X.0000) :

Coding style: the PSR12 operator spacing rules are now disabled at the top of the PHP files, as string concatenations are
written without spaces.
Coding style: the header docblock of the PHP files is now followed by a single blank line.
Coding style: useless MOODLE_INTERNAL checks are removed from the PHP files that only declare a class.
Coding style: MOODLE_INTERNAL checks are added or moved before the first instruction of the included PHP files.

=============== 2026021500 (X.X.0001) :

Coding style: phpcs and phpmd fixes (docblocks, short arrays, language strings order, unused variables...). No
functional change.

=============== 2026021500 (X.X.0002) :

Coding style: multi-line calls, class braces, control structures and switch cases now follow the PSR12 rules. No
functional change.
