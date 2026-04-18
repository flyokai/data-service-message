# flyokai/data-service-message

Inter-service DTO definitions (Request/Response classes) for async channel-based messaging.

See [AGENTS.md](AGENTS.md) for detailed module knowledge.

## Quick Reference

- **Request/Response pairs**: Ping/Pong, AccessToken/AccessGranted, EchoIterator, DdlTableDefinition, RunReindex
- **All implement**: `Wtsergo\AmpChannelDispatcher\{Request,Response}`
- **Correlation**: Response.requestId matches Request.id
- **Marker**: `LicWiseRequest` for license-requiring operations
