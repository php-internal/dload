<?php

declare(strict_types=1);

namespace Internal\DLoad\Tools\StructArmed\Rule;

use Boundwize\StructArmed\Analyser\ClassNode;
use Boundwize\StructArmed\Analyser\ClassSignature;
use Boundwize\StructArmed\Rule\MultipleRuleViolationInterface;
use Boundwize\StructArmed\Rule\RuleViolation;
use Boundwize\StructArmed\Rule\SignatureTypesAwareRuleInterface;

/**
 * A class on a module's surface must not name an internal type in its signature.
 * Internal types are implementation detail; surfacing one in a public or protected
 * parameter, return, or property drags it into the module contract. Only classes under
 * an Internal namespace are exempt: internal-to-internal coupling stays behind the module
 * boundary (and any cross-module leak is caught by [InternalIsUsableOnlyWithinItsPackageRule]).
 *
 * The @internal tag grants no exemption: DLoad is an application, so nearly every class
 * carries it, and the module boundary is drawn by the namespace alone.
 */
final readonly class InternalMustNotLeakIntoPublicSignatureRule implements SignatureTypesAwareRuleInterface, MultipleRuleViolationInterface
{
    private const SEGMENT = '\\Internal\\';

    public function __construct(
        private string $layer,
    ) {}

    public function appliesTo(ClassNode $classNode): bool
    {
        return $classNode->isInLayer($this->layer) && !\str_contains($classNode->className, self::SEGMENT);
    }

    public function evaluate(ClassNode $classNode): ?RuleViolation
    {
        return $this->evaluateAll($classNode)[0] ?? null;
    }

    /**
     * @return list<RuleViolation>
     */
    public function evaluateAll(ClassNode $classNode): array
    {
        $violations = [];
        $hasPrivateConstructor = $this->hasPrivateConstructor($classNode);

        foreach ($classNode->signatures as $signature) {
            $type = $signature->type;

            if (isset($violations[$type]) || ! $signature->isExposed() || ! \str_contains($type, self::SEGMENT)) {
                continue;
            }

            // Typed constants are not part of the surface this rule guards.
            if ($signature->kind === ClassSignature::CONSTANT) {
                continue;
            }

            // A privately promoted constructor param is a private property, not surface:
            // StructArmed records it a second time as a param of the (public) constructor.
            // Nothing promoted by a private constructor counts either.
            if ($signature->isPromoted && ($hasPrivateConstructor || $signature->kind === ClassSignature::PARAM)) {
                continue;
            }

            $violations[$type] = new RuleViolation(
                message: \sprintf(
                    '%s [%s] exposes internal type [%s] in its public signature',
                    $classNode->getType(),
                    $classNode->className,
                    $type,
                ),
                file: $classNode->file,
                line: $classNode->line,
                className: $classNode->className,
                layer: $classNode->layer,
            );
        }

        return \array_values($violations);
    }

    private function hasPrivateConstructor(ClassNode $classNode): bool
    {
        foreach ($classNode->methods as $method) {
            if ($method->isConstructor()) {
                return $method->visibility === 'private';
            }
        }

        return false;
    }
}
