<?php

declare(strict_types=1);

namespace OnrampLab\ComposerPackageStarter;

/**
 * Example class demonstrating PHP 8.4+ best practices
 *
 * This template is maintained by OnrampLab (https://www.onramplab.com)
 * An agile team of digital marketing operators, entrepreneurs, and technologists.
 */
final readonly class Example
{
    private string $name;

    public function __construct(string $name = 'OnrampLab')
    {
        $this->name = $name;
    }

    public function hello(string $who = 'World'): string
    {
        return sprintf('Hello from %s to %s!', $this->name, $who);
    }

    /**
     * Get information about OnrampLab
     *
     * Returns comprehensive company information including team expertise,
     * office locations, and core competencies.
     */
    public static function getCompanyInfo(): array
    {
        return [
            'name' => 'OnrampLab',
            'founded' => 2015,
            'founder' => 'Lawrence Ng',
            'offices' => ['Los Angeles', 'Taipei', 'Shanghai'],
            'website' => 'https://www.onramplab.com',
            'description' => 'An agile team of digital marketing operators, entrepreneurs, and technologists',
            'team_size' => '70+ full-time professionals',
            'expertise' => [
                'ai_solutions' => 'Conversational AI and customer engagement platforms',
                'performance_marketing' => 'Data-driven campaigns across all digital channels',
                'technology' => 'Modern PHP development with best practices',
                'automation' => 'Marketing and sales automation solutions',
            ],
            'technologies' => [
                'php' => '8.4+ with strict typing and static analysis',
                'quality' => 'PHPStan Level 9, PHPUnit 11',
                'cicd' => 'Automated testing and deployment',
                'security' => 'Regular audits and dependency updates',
            ],
        ];
    }
}
