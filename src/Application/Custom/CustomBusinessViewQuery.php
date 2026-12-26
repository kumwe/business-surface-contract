<?php

declare(strict_types=1);

namespace Kumwe\BusinessSurface\Contract\Application\Custom;

use Kumwe\Context\Value\ExecutionContext;
use Kumwe\Record\Model\BusinessRecordRequestGuard;
use Kumwe\Record\Query\RecordQuerySpecification;

/** Validated, delivery-neutral query for one signed custom business view. @since 0.2.0 */
final readonly class CustomBusinessViewQuery
{
    /** @var CustomBusinessContext Neutral coordinates for the handler. @since 0.2.0 */
    public CustomBusinessContext $context;

    /**
     * @param  ExecutionContext          $context                 Authenticated host-issued context for the active
     *     invocation.
     * @param  string                    $definitionIdentifier    Published business definition UUID or multi-segment
     *     handle the view belongs to.
     * @param  string                    $view                    Manifest-declared handle of the custom view being
     *     rendered.
     * @param  RecordQuerySpecification  $records                 Bounded browse specification selecting the records
     *     the view draws on.
     * @param  array<string, mixed>      $parameters              Caller-supplied view parameters, budget-checked as a
     *     custom payload.
     * @param  ?string                   $organizationIdentifier  Organization scope, when the definition requires one.
     * @param  ?string                   $recordId                Single record the view is anchored to, or null for a
     *     collection view.
     *
     * @since  0.2.0
     */
    public function __construct(
        ExecutionContext $context,
        public string $definitionIdentifier,
        public string $view,
        public RecordQuerySpecification $records,
        public array $parameters = [],
        public ?string $organizationIdentifier = null,
        public ?string $recordId = null,
    ) {
        $this->context = new CustomBusinessContext($context);
        BusinessRecordRequestGuard::definition($definitionIdentifier);
        BusinessRecordRequestGuard::handle($view, 'view');
        BusinessRecordRequestGuard::organization($organizationIdentifier);
        if ($recordId !== null) {
            BusinessRecordRequestGuard::record($recordId);
        }
        CustomBusinessPayload::assertObject($parameters, 'view query');
    }
}
