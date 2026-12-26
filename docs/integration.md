# Integration

A host installs the exact verified release and supplies implementations of public ports where applicable. Package methods never grant authority; authorize before invoking persistence or returning data. Preserve caller transaction and optimistic-concurrency boundaries.

Read [source-map.json](source-map.json) for every namespace replacement. Delete old production declarations and move their behavior tests to this package only after release verification. Keep host service, database, trust/lifecycle, delivery, browser, recovery and composition tests in App. No aliases or dual PSR-4 roots are supported.

## Custom handlers in 0.2.0

Hosts construct queries and commands with the authorized execution context as before. The public
`context` property now contains a detached `CustomBusinessContext`. It exposes site, actor,
organization, workspace, request, correlation and delivery surface. Pass this exact object to the
SDK record reader during the callback. The host must associate it with the active invocation by
identity and invalidate that association on return or failure. Never resolve authority from matching
strings. Replace any use of host session or principal methods with policy-checked host operations.
