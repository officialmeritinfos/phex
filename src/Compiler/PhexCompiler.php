<?php

declare(strict_types=1);

namespace PhexLang\Phex\Compiler;

/**
 * Class PhexCompiler.
 *
 * The main compilation engine for the Phex language.
 *
 * RESPONSIBILITIES:
 * - Accept raw Phex/PHP source code.
 * - Analyze and transform Phex-specific syntax.
 * - Emit valid PHP source code.
 *
 * CURRENT BEHAVIOR:
 * In this initial version, the compiler behaves as a pass-through compiler.
 * This means the given source code is returned unchanged.
 *
 * This is intentional because Phex must first prove its most important rule:
 * valid PHP must remain valid Phex.
 */
final class PhexCompiler
{
    /**
     * Compile Phex source code into PHP source code.
     *
     * @param string $source The raw Phex or PHP source code.
     *
     * @return string The compiled PHP source code.
     */
    public function compile(string $source): string
    {
        return $source;
    }
}