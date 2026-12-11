# AI / Automated News

## Provider abstraction
Business logic calls an internal AI provider contract. Provider adapters can be selected/configured without rewriting editorial workflow. Planned examples: OpenAI, Anthropic, Gemini, Mistral.

## Workflow
Sources/RSS/APIs -> source items -> deduplication -> relevance/fact extraction -> AI drafting -> validation -> draft or publication.
Do not ask a model to invent current news without source material.

## Provenance
Always store internally:
- provider/model;
- generation date;
- prompt/template version;
- source URLs/metadata;
- usage/cost metadata when available;
- validation result.

## Disclosure
Global setting: always / never / per-article.
Per article: inherit / show / hide.
Internal provenance is never removed just because public disclosure is hidden.

## Safety/quality
Start in draft mode. Automatic publication is a later configurable policy after reliable validation.

## Experimental editorial watch POC
`editorial:watch` is a CLI-only experiment. It always remains non-persisting: with or without `--dry-run`, it must not create or modify an article, media, user, restaurant, e-mail, queue job or editorial table. It may make a real billable OpenAI request and writes only private technical reports under `storage/app/editorial-watch/`.

The workflow calls the internal `EditorialWatchProvider` contract; the first adapter is OpenAI Responses API with the current `web_search` tool, required tool use, a bounded `max_tool_calls`, bounded output tokens and an HTTP timeout. The business workflow must never call an OpenAI SDK or HTTP endpoint directly. The current adapter requests JSON Schema structured output and retains only source URLs supplied by Responses API citations or returned web-search sources; URLs merely produced by model text are not accepted.

Each retained candidate needs two distinct returned domains and a score at least equal to `--min-score`. The source-reliability score is calculated from returned domains, not asserted by the model. A candidate failing that independent check is reported as `recherche_complementaire`, never as ready to write. Cost is calculated from returned token usage and the versioned official pricing reference; it is an estimate rather than a billing guarantee. No cron, queue, web route, Filament UI, article drafting or publication belongs to this POC.
