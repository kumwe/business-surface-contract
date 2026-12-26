# Changelog

## Unreleased

## [0.2.0]

- Deliver only seven identity and trace coordinates to custom actions and views. Handlers receive a detached CustomBusinessContext. Hosts keep the original execution context for policy decisions.

- Standardize linked package/CI/runtime badges and current Core contract documentation.
- Replace the obsolete handoff schema with the strict release record and preserve refusal regressions.
- Remove obsolete VCS overrides; retain exact dependency versions and validate ordinary Packagist resolution.

## [0.1.4]

- Align the change set with the ledger record: KUMWE-CS-2026-034 (kumwe/content-model's) becomes KUMWE-CS-2026-038, the sequence of KUMWE-MIG-2026-038, because the Kumwe App ledger requires both identifiers to share one sequence (D-GOV-2), never renumbers (D-GOV-3) and refuses the inconsistent pair.
- Select the published successors Idempotency 0.1.3, Record Model 0.1.4 and Record Query 0.1.4, whose corrected records a consumer ledger can adopt; runtime source, public API and every other dependency pin are unchanged.

## [0.1.3]

- Select the complete published and schema-valid dependency tuple: Context 0.1.2, Contribution 0.1.1, Conversion 0.1.5, Canonical JSON 0.1.1, Idempotency 0.1.2, Record Model and Query 0.1.3, and Record Values 0.1.4.
- Validate all three canonical manifests and the complete handoff with pinned Ajv2020/YAML and 12 refusal regressions in the mandatory PR/post-rebase gate.
- Preserve the published 0.1.2 release and every runtime signature, strategy conformance, behavior/boundary and no-dev archive gate. Independent final release verification remains separate from publication; App integration remains a later task.

## [0.1.2]

- Exercise external action handlers, view handlers and field presenters through package-owned
  conformance fixtures, preserving typed context, selection, replay and safe output boundaries.

- Align the portable business surface dependency evidence with exact Composer requirements and
  enforce it in the complete quality gate, including negative drift regression fixtures.
- Prepare the coordinated published record-package dependency train without development aliases
  or local production repositories. Preserve behavior, boundary, conformance and archive-consumer gates.
- Refresh public release manifests and handoff evidence for this successor. Independent artifact
  and dependency verification remains separate from source readiness and publication.

## [0.1.1] - 2026-09-07

- Enforce secret-editor non-retention, read-context immutability, approved canonical field input types and detached input arrays. Reject mutable custom payload/presentation references and malformed error lists.
- Verify API documentation, full method signatures, parameter defaults, properties and constant values against deterministic generated metadata.
- Add package-owned regression and hostile-input tests; refresh the extraction handoff and dependency status.
- This is a release candidate record. Publication follows human merge and the package gate; independent release verification and App integration are separate.

## [0.1.0] - 2026-09-07

- Extract the canonical runtime types recorded in docs/source-map.json and their behavior tests.
- Add standalone Composer, strict analysis, API, archive and clean consumer gates.
- Preserve the merged source extraction and all package-owned behavior tests.
- NRM-2026-038: enabling-refactor; completion_claim: false.
- Publication requires package checks and stable dependency version/source identity; independent attestations and App adoption remain separate.
- Replace deleted Canonical JSON candidate branch with published 0.1.1; use Business Definition 0.1.0 and its exact Sequence 0.2.0 dependency.
- Pin the published Idempotency, Record Values, Record Model and Record Query 0.1.0 dependencies.
- Record the first release for automatic publication after the complete post-rebase package gate.
