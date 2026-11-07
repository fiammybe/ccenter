<?php

use PHPUnit\Framework\TestCase;

/** Every language defines the same constants as English, and the code only uses constants English defines. */
final class LanguageTest extends TestCase
{
    private const ROOT = __DIR__ . '/../../language';
    /** constants that are not language texts, or belong to the core */
    private const NOT_TEXTS = ['/^_CC_TPL_/', '/^_CC_OPTDEFS$/', '/^_CC_WIDGET_TPL$/', '/^_MD_A_MYMENU_/', '/^_PREVIEW$/'];

    private static function defined(string $file): array
    {
        preg_match_all('/define\s*\(\s*[\'"]([A-Z0-9_]+)[\'"]/', file_get_contents($file), $m);
        return array_values(array_unique($m[1]));
    }

    private static function languages(): array
    {
        return array_map('basename', glob(self::ROOT . '/*', GLOB_ONLYDIR));
    }

    public function testSupportedLanguages(): void
    {
        $this->assertSame(['english', 'german', 'ja_utf8', 'nederlands', 'portuguese'], self::languages());
    }

    /** @dataProvider languageFiles */
    public function testSameConstantsAsEnglish(string $lang, string $file): void
    {
        $english = self::defined(self::ROOT . "/english/$file");
        $this->assertFileExists(self::ROOT . "/$lang/$file");
        $other = self::defined(self::ROOT . "/$lang/$file");
        // the texts of the earlier version that only some languages had are tolerated, missing ones are not
        $this->assertSame([], array_values(array_diff($english, $other)), "$lang/$file lacks constants");
    }

    public static function languageFiles(): array
    {
        $cases = [];
        foreach (['german', 'ja_utf8', 'nederlands', 'portuguese'] as $lang) {
            foreach (['admin.php', 'blocks.php', 'common.php', 'main.php', 'modinfo.php'] as $file) {
                $cases["$lang $file"] = [$lang, $file];
            }
        }
        return $cases;
    }

    /** @dataProvider languagesWithMail */
    public function testMailTemplates(string $lang): void
    {
        foreach (glob(self::ROOT . '/english/mail_template/*.tpl') as $tpl) {
            $this->assertFileExists(self::ROOT . "/$lang/mail_template/" . basename($tpl));
        }
    }

    public static function languagesWithMail(): array
    {
        return [['german'], ['ja_utf8'], ['nederlands'], ['portuguese']];
    }

    public function testCodeUsesOnlyDefinedConstants(): void
    {
        $known = [];
        foreach (glob(self::ROOT . '/english/*.php') as $file) {
            $known = array_merge($known, self::defined($file));
        }
        $used = [];
        $root = dirname(self::ROOT);
        $iterator = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($root, FilesystemIterator::SKIP_DOTS));
        foreach ($iterator as $file) {
            $path = $file->getPathname();
            if (!preg_match('/\.(php|html)$/', $path) || preg_match('#/(vendor|tests|tools|language|openspec|sql)/#', $path)) {
                continue;
            }
            preg_match_all('/\b(_(?:AM|MD|MI|BL|CC)_[A-Z0-9_]+)\b/', file_get_contents($path), $m);
            foreach ($m[1] as $name) {
                $used[$name][] = substr($path, strlen($root) + 1);
            }
        }
        $missing = [];
        foreach ($used as $name => $files) {
            foreach (self::NOT_TEXTS as $pattern) {
                if (preg_match($pattern, $name)) {
                    continue 2;
                }
            }
            if (!in_array($name, $known, true)) {
                $missing[] = $name . ' (' . $files[0] . ')';
            }
        }
        sort($missing);
        $this->assertSame([], $missing, 'constants used in the code but not defined in language/english');
    }
}
