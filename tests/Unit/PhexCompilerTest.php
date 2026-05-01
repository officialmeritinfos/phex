<?php

declare(strict_types=1);

use PhexLang\Phex\Compiler\PhexCompiler;

/**
 * PhexCompilerTest.
 *
 * PURPOSE:
 * - Verify the foundational behavior of the Phex compiler.
 * - Ensure plain PHP code remains valid Phex code.
 *
 * WHY THIS MATTERS:
 * Phex is designed as a superset of PHP. Therefore, any valid PHP source
 * must compile successfully without being broken or unexpectedly changed.
 */
it('compiles plain php without modification', function (): void {
    $source = <<<'PHP'
<?php

echo "Hello World";
PHP;

    $compiler = new PhexCompiler();

    $compiled = $compiler->compile($source);

    expect($compiled)->toContain('Hello World');
});