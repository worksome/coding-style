<?php

namespace Worksome\CodingStyle\Rector\Generic;

use PhpParser\Node;
use PhpParser\Node\AttributeGroup;
use PhpParser\NodeTraverser;
use Rector\Contract\Rector\ConfigurableRectorInterface;
use Rector\Rector\AbstractRector;
use Symplify\RuleDocGenerator\ValueObject\CodeSample\CodeSample;
use Symplify\RuleDocGenerator\ValueObject\RuleDefinition;

class DisallowedAttributesRector extends AbstractRector implements ConfigurableRectorInterface
{
    /** @var array<class-string> */
    private array $disallowedAttributes = [];

    public function getRuleDefinition(): RuleDefinition
    {
        return new RuleDefinition(
            'Remove attributes which are not allowed.',
            [
                new CodeSample(
                    <<<PHP
                    #[NotAllowed]
                    class MyClass {}
                    PHP,
                    'class MyClass {}',
                ),
            ]
        );
    }

    /** {@inheritdoc} */
    public function getNodeTypes(): array
    {
        return [AttributeGroup::class];
    }

    /** {@inheritdoc} */
    public function configure(array $configuration): void
    {
        $this->disallowedAttributes = $configuration;
    }

    /** @param Node\AttributeGroup $node */
    public function refactor(Node $node)
    {
        $hasChanged = false;

        foreach ($node->attrs as $key => $attribute) {
            if (! $this->isNames($attribute, $this->disallowedAttributes)) {
                continue;
            }

            unset($node->attrs[$key]);
            $hasChanged = true;
        }

        if (! $hasChanged) {
            return null;
        }

        if ($node->attrs === []) {
            return NodeTraverser::REMOVE_NODE;
        }

        $node->attrs = array_values($node->attrs);

        return $node;
    }
}
