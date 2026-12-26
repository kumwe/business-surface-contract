<?php

declare(strict_types=1);

namespace Kumwe\BusinessSurface\Contract\Application\Custom;

use Kumwe\Context\Value\ExecutionContext;

/**
 * Identity and tracing coordinates for one custom business invocation.
 *
 * The host retains authority. Copy only scalar coordinates so neither a handler nor
 * a retained command can recover a principal, session, proof or host context.
 *
 * @since  0.2.0
 */
final readonly class CustomBusinessContext
{
    private string $site;
    private string $actor;
    private ?string $organization;
    private ?string $workspace;
    private string $request;
    private string $correlation;
    private string $surface;

    /** @param ExecutionContext $context Host-authorized invocation to project. @since 0.2.0 */
    public function __construct(ExecutionContext $context)
    {
        $this->site = $context->siteIdentifier();
        $this->actor = $context->actorId();
        $this->organization = $context->organizationIdentifier();
        $this->workspace = $context->workspaceIdentifier();
        $this->request = $context->requestId();
        $this->correlation = $context->correlationId();
        $this->surface = $context->deliverySurface();
    }

    /** @return string Site of this invocation. @since 0.2.0 */
    public function siteIdentifier(): string
    {
        return $this->site;
    }

    /** @return string Human or system actor identifier. @since 0.2.0 */
    public function actorId(): string
    {
        return $this->actor;
    }

    /** @return ?string Selected organization, when present. @since 0.2.0 */
    public function organizationIdentifier(): ?string
    {
        return $this->organization;
    }

    /** @return ?string Selected workspace, when present. @since 0.2.0 */
    public function workspaceIdentifier(): ?string
    {
        return $this->workspace;
    }

    /** @return string Request identifier. @since 0.2.0 */
    public function requestId(): string
    {
        return $this->request;
    }

    /** @return string Trace correlation identifier. @since 0.2.0 */
    public function correlationId(): string
    {
        return $this->correlation;
    }

    /** @return string Originating delivery surface. @since 0.2.0 */
    public function deliverySurface(): string
    {
        return $this->surface;
    }
}
