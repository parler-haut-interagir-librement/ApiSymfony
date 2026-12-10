<!-- phil-dev source-sha256=a764343b9793d183d6d31c8c32e1b7f84d4fdf88ed4b9109aa84055fcf04849d -->
# Points d'extension

ApiSymfony est un gabarit : une application part d'une copie et en possède chaque fichier. Cette page dit ce qu'une
application change d'abord, où cela se trouve, et ce que le reste du gabarit en attend.

## Ressources

| Quoi | Où | Ce qu'attend le gabarit |
|---|---|---|
| Une ressource de l'API | une entité Doctrine marquée `#[ApiResource]`, comme [`Book`](../../src/Entity/Book.php), et son dépôt, comme [`BookRepository`](../../src/Repository/BookRepository.php) | Trouvée n'importe où dans `src/` par `auto_discover_entities` ; un champ ajouté demande une migration (`bin/console make:migration`), et les groupes du sérialiseur disent ce qui se lit et ce qui s'écrit |
| Les droits des opérations qui écrivent | l'expression `security` de chaque opération, comme `Book::WRITE` | Une portée du jeton, vérifiée par le voteur `API_SCOPE` de `phil/api-keys-bundle` ; chaque portée est déclarée dans [`phil_api_keys.yaml`](../../config/packages/phil_api_keys.yaml) |
| Les données d'exemple | [`SeedExampleCommand`](../../src/Command/SeedExampleCommand.php), [`BookFactory`](../../tests/Factory/BookFactory.php) | La commande ne remplit qu'une base vide ; les tests de l'API bâtissent leurs livres avec Foundry |
| Le contrat OpenAPI | [`phil_api_contract.yaml`](../../config/packages/phil_api_contract.yaml) | `OpenApiContractTest` vérifie le document au niveau `recommended` ; une erreur sous `/api` reçoit une réponse en détails de problème (RFC 9457) |

## Clients et sécurité

| Quoi | Où | Ce qu'attend le gabarit |
|---|---|---|
| Les propriétaires des jetons | le fournisseur `api_clients` de [`security.yaml`](../../config/packages/security.yaml) | Gardés en mémoire dans le gabarit ; une application avec des comptes le remplace par son propre fournisseur, un fournisseur d'entités par exemple |
| Les jetons | [`phil_api_keys.yaml`](../../config/packages/phil_api_keys.yaml) | `API_KEYS_HASH_KEY` contient 32 octets aléatoires ou plus, tirés du coffre des secrets hors du développement |
| Les requêtes d'autres origines | [`phil_cors.yaml`](../../config/packages/phil_cors.yaml) | Permises sur `/api` seulement, depuis les origines que `CORS_ALLOW_ORIGIN` reconnaît |
| Les rapports d'erreurs | [`sentry.yaml`](../../config/packages/sentry.yaml) | Envoyés en production seulement, quand `SENTRY_DSN` est défini |

## La page d'accueil

| Quoi | Où | Ce qu'attend le gabarit |
|---|---|---|
| La page | [`HomeAction`](../../src/Controller/HomeAction.php), son gabarit Twig dans `templates/App/Controller/` | La route porte le nom de la classe, comme `HomeAction::class` |
| Les langues | [`translation.yaml`](../../config/packages/translation.yaml), [`translations`](../../translations) | Chaque clé en anglais et en français |

## Tâches et portes de qualité

| Quoi | Où | Ce qu'attend le gabarit |
|---|---|---|
| Une tâche | [`castor.php`](../../castor.php) | Chaque tâche passe par Castor ; `composer.json` ne contient aucun script de tâche |
| Une exception à une porte commune | [`phil-dev.php`](../../phil-dev.php) | Une bibliothèque utilisée par `src/` s'ajoute à `deptrac.allow` après que `composer.json` l'exige ; un paquet utilisé seulement par la configuration va dans `unused.ignore` |
