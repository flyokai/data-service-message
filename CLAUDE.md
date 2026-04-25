# flyokai/data-service-message

> User docs → [`README.md`](README.md) · Agent quick-ref → [`CLAUDE.md`](CLAUDE.md) · Agent deep dive → [`AGENTS.md`](AGENTS.md)

Inter-service DTO definitions (Request/Response classes) for async channel-based messaging.

See [AGENTS.md](AGENTS.md) for detailed module knowledge.

## Quick Reference

- **Request/Response pairs**: Ping/Pong, AccessToken/AccessGranted, EchoIterator, DdlTableDefinition, RunReindex
- **All implement**: `Flyokai\AmpChannelDispatcher\{Request,Response}`
- **Correlation**: Response.requestId matches Request.id
- **Marker**: `LicWiseRequest` for license-requiring operations
