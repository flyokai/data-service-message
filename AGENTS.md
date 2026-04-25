# flyokai/data-service-message

> User docs → [`README.md`](README.md) · Agent quick-ref → [`CLAUDE.md`](CLAUDE.md) · Agent deep dive → [`AGENTS.md`](AGENTS.md)

Inter-service DTO definitions for request/response messaging over async channels.

## Key Abstractions

### Request Classes (implement `Flyokai\AmpChannelDispatcher\Request`)
| Class | Purpose | Properties |
|-------|---------|-----------|
| `Request\Ping` | Health check | id only |
| `Request\AccessToken` | Token validation | `token: string` |
| `Request\EchoIterator` | Remote iterator echo | `iteratorId: int` |
| `ServiceRequest\DdlTableDefinition` | Request table schema | `tableNames: array` |
| `ServiceRequest\RunReindex` | Trigger reindexing | `updateIds: array<int>`, `indexerIds: ?array` |

### Response Classes (implement `Flyokai\AmpChannelDispatcher\Response`)
| Class | Purpose | Properties |
|-------|---------|-----------|
| `Response\Pong` | Ping response | `requestId: int` |
| `Response\AccessGranted` | Token valid | `requestId: int` |
| `Response\EchoIterator` | Iterator echo response | `iteratorId: int`, `requestId: int` |
| `ClientResponse\DdlTableDefinition` | Table definitions | `tableJar: DdlTableJar`, `requestId: int` |

### LicWiseRequest Interface
Marker interface for requests that require license validation.

### Magento DTOs
- `Magento\Dto\BatchInfo` — batch metadata: `rowIdsToEntityIds`, `entityIdsCondition`, `id`
- `Magento\Dto\ProductBatchInfo` — extends with `resolvedSkus`, `rowIdsCondition`

### Helper\Locale
Number formatting with locale support. Special handling for Japanese (ja_JP) and Arabic locales.

## Patterns

- All request/response classes use `RequestTrait`/`ResponseTrait` from amp-channel-dispatcher
- Message ID auto-generated via trait
- Response always contains `requestId` for correlation
- All properties `readonly`, constructor-driven
- DTOs use `DtoTrait` from data-mate for serialization

## Message Flow
```
Client Code → ServiceData\Request\* → AmpChannelDispatcher → Data-Service Handler → ServiceData\Response\* → Client
```

## Dependencies
- `flyokai/data-mate` (DTO infrastructure)
- `flyokai/amp-channel-dispatcher` (async messaging)
