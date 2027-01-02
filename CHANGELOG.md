# Changelog

## [2.90.0](https://github.com/didit-protocol/sdk-php/compare/v2.89.0...v2.90.0) (2027-01-02)


### API changes that can break typed code

* **spec:** `phone.assess_risk()` (`POST /v3/phone/risk/`): request body `tier`: enum value `social` removed ([36d2fc7](https://github.com/didit-protocol/sdk-php/commit/36d2fc7c34512dc3747d51460af89932c1a002fb))
* **spec:** `sessions.import_shared()` (`POST /v3/session/import-shared/`): response `id_verifications[].personal_number`: can now be null ([36d2fc7](https://github.com/didit-protocol/sdk-php/commit/36d2fc7c34512dc3747d51460af89932c1a002fb))
* **spec:** `sessions.retrieve_decision()` (`GET /v3/session/{sessionId}/decision/`): response `id_verifications[].personal_number`: can now be null ([36d2fc7](https://github.com/didit-protocol/sdk-php/commit/36d2fc7c34512dc3747d51460af89932c1a002fb))


### Features

* **spec:** sync API spec 2027-01-02 ([36d2fc7](https://github.com/didit-protocol/sdk-php/commit/36d2fc7c34512dc3747d51460af89932c1a002fb))

## [2.89.0](https://github.com/didit-protocol/sdk-php/compare/v2.88.0...v2.89.0) (2026-12-31)


### Features

* **spec:** sync API spec 2026-12-31 ([38472f8](https://github.com/didit-protocol/sdk-php/commit/38472f845ed900e88919302dedd427e850cd3662))

## [2.88.0](https://github.com/didit-protocol/sdk-php/compare/v2.87.0...v2.88.0) (2026-12-31)


### Features

* **spec:** sync API spec 2026-12-31 ([2d025e0](https://github.com/didit-protocol/sdk-php/commit/2d025e0cf17dc121d3202bf11a27d4d0ecc66a2d))

## [2.87.0](https://github.com/didit-protocol/sdk-php/compare/v2.86.0...v2.87.0) (2026-12-30)


### Features

* **spec:** sync API spec 2026-12-30 ([0cb5ebc](https://github.com/didit-protocol/sdk-php/commit/0cb5ebcd92445bf8916db3bc06b1ed1531dc3b06))

## [2.86.0](https://github.com/didit-protocol/sdk-php/compare/v2.85.0...v2.86.0) (2026-12-27)


### Features

* **spec:** sync API spec 2026-12-27 ([f4fc4ca](https://github.com/didit-protocol/sdk-php/commit/f4fc4ca948a46ae1d9091e896995f00f62865d89))

## [2.85.0](https://github.com/didit-protocol/sdk-php/compare/v2.84.2...v2.85.0) (2026-12-26)


### Features

* **webhooks:** type the wallet.alert.triggered event ([a08a823](https://github.com/didit-protocol/sdk-php/commit/a08a823eacf513ef260862560d8dc4ca9fe0c08e))

## [2.84.2](https://github.com/didit-protocol/sdk-php/compare/v2.84.1...v2.84.2) (2026-12-26)


### Performance Improvements

* **core:** stream uncached binary downloads to disk ([#388](https://github.com/didit-protocol/sdk-php/issues/388)) ([b9c8dd3](https://github.com/didit-protocol/sdk-php/commit/b9c8dd30e7e8f35931bb2ce7e0d3989e14bab1ee))

## [2.84.1](https://github.com/didit-protocol/sdk-php/compare/v2.84.0...v2.84.1) (2026-12-26)


### Bug Fixes

* **pagination:** retain current path for query-only links ([#387](https://github.com/didit-protocol/sdk-php/issues/387)) ([b5938ab](https://github.com/didit-protocol/sdk-php/commit/b5938ab2334583df2a7bfb9a551050c09807aca9))

## [2.84.0](https://github.com/didit-protocol/sdk-php/compare/v2.83.0...v2.84.0) (2026-12-26)


### API changes that can break typed code

* **spec:** `proof_of_address.verify()` (`POST /v3/poa/`): response `poa.poa_parsed_address.formatted_address`: removed ([8dec126](https://github.com/didit-protocol/sdk-php/commit/8dec126330512c9d1d834b0a27e3a8ec57aaa71c))
* **spec:** `proof_of_address.verify()` (`POST /v3/poa/`): response `poa.poa_parsed_address.raw_results`: removed ([8dec126](https://github.com/didit-protocol/sdk-php/commit/8dec126330512c9d1d834b0a27e3a8ec57aaa71c))


### Features

* **spec:** sync API spec 2026-12-25 ([fd11162](https://github.com/didit-protocol/sdk-php/commit/fd1116257645bb41ec1d4286d5120e5d21d44c79))
* **spec:** sync API spec 2026-12-26 ([8dec126](https://github.com/didit-protocol/sdk-php/commit/8dec126330512c9d1d834b0a27e3a8ec57aaa71c))

## [2.83.0](https://github.com/didit-protocol/sdk-php/compare/v2.82.0...v2.83.0) (2026-12-25)


### Features

* **spec:** sync API spec 2026-12-25 ([28406be](https://github.com/didit-protocol/sdk-php/commit/28406be50ca100c48577f7b5aee1c745d3a6e590))

## [2.82.0](https://github.com/didit-protocol/sdk-php/compare/v2.81.0...v2.82.0) (2026-12-24)


### Features

* **spec:** sync API spec 2026-12-24 ([3939f3d](https://github.com/didit-protocol/sdk-php/commit/3939f3dd152e2b188bc5ad80b69c800e0cc3b010))

## [2.81.0](https://github.com/didit-protocol/sdk-php/compare/v2.80.0...v2.81.0) (2026-12-24)


### Features

* **spec:** sync API spec 2026-12-24 ([d3bc09c](https://github.com/didit-protocol/sdk-php/commit/d3bc09c61de7d7662844086f8a3d2995743e34f7))

## [2.80.0](https://github.com/didit-protocol/sdk-php/compare/v2.79.0...v2.80.0) (2026-12-24)


### Features

* **spec:** sync API spec 2026-12-24 ([fc740d8](https://github.com/didit-protocol/sdk-php/commit/fc740d81894d8ea9d6c45cb1de7c0fa3be56f7e9))

## [2.79.0](https://github.com/didit-protocol/sdk-php/compare/v2.78.0...v2.79.0) (2026-12-24)


### API changes that can break typed code

* **spec:** `sessions.import_shared()` (`POST /v3/session/import-shared/`): response `signatures[].documents[].fields[].value_unavailable_reason`: enum value `source_empty` removed ([8929388](https://github.com/didit-protocol/sdk-php/commit/892938869cc8f364c0af453c2d3d156e83c8f188))
* **spec:** `sessions.retrieve_decision()` (`GET /v3/session/{sessionId}/decision/`): response `signatures[].documents[].fields[].value_unavailable_reason`: enum value `source_empty` removed ([8929388](https://github.com/didit-protocol/sdk-php/commit/892938869cc8f364c0af453c2d3d156e83c8f188))
* **spec:** `sessions.signatures.resend()` (`POST /v3/session/{sessionId}/signatures/{nodeId}/signers/{signerId}/resend/`): response `signatures[].documents[].fields[].value_unavailable_reason`: enum value `source_empty` removed ([8929388](https://github.com/didit-protocol/sdk-php/commit/892938869cc8f364c0af453c2d3d156e83c8f188))
* **spec:** `sessions.signatures.validate()` (`POST /v3/session/{sessionId}/signatures/{nodeId}/validate/`): response `signatures[].documents[].fields[].value_unavailable_reason`: enum value `source_empty` removed ([8929388](https://github.com/didit-protocol/sdk-php/commit/892938869cc8f364c0af453c2d3d156e83c8f188))
* **spec:** `sessions.signatures.void()` (`POST /v3/session/{sessionId}/signatures/{nodeId}/void/`): response `signatures[].documents[].fields[].value_unavailable_reason`: enum value `source_empty` removed ([8929388](https://github.com/didit-protocol/sdk-php/commit/892938869cc8f364c0af453c2d3d156e83c8f188))


### Features

* **spec:** sync API spec 2026-12-24 ([8929388](https://github.com/didit-protocol/sdk-php/commit/892938869cc8f364c0af453c2d3d156e83c8f188))

## [2.78.0](https://github.com/didit-protocol/sdk-php/compare/v2.77.0...v2.78.0) (2026-12-23)


### API changes that can break typed code

* **spec:** `id_verification.verify()` (`POST /v3/id-verification/`): response `id_verification.barcodes[].data_raw`: removed ([24d6dd1](https://github.com/didit-protocol/sdk-php/commit/24d6dd1e221879899f731f6cbe017c21f61714d1))


### Features

* **spec:** sync API spec 2026-12-23 ([24d6dd1](https://github.com/didit-protocol/sdk-php/commit/24d6dd1e221879899f731f6cbe017c21f61714d1))

## [2.77.0](https://github.com/didit-protocol/sdk-php/compare/v2.76.0...v2.77.0) (2026-12-22)


### Features

* **spec:** sync API spec 2026-12-22 ([b6ac9a7](https://github.com/didit-protocol/sdk-php/commit/b6ac9a7d394bd92d9af8b8aef0a67a2632f4904c))

## [2.76.0](https://github.com/didit-protocol/sdk-php/compare/v2.75.0...v2.76.0) (2026-12-22)


### API changes that can break typed code

* **spec:** `sessions.create()` (`POST /v3/session/`): response `signers[].name`: can now be null ([844c20f](https://github.com/didit-protocol/sdk-php/commit/844c20fd43e0847d6eb431b316532737a31c5826))
* **spec:** `sessions.import_shared()` (`POST /v3/session/import-shared/`): response `signatures[].signer.name_source`: enum value `verified_id` removed ([844c20f](https://github.com/didit-protocol/sdk-php/commit/844c20fd43e0847d6eb431b316532737a31c5826))
* **spec:** `sessions.retrieve_decision()` (`GET /v3/session/{sessionId}/decision/`): response `signatures[].signer.name_source`: enum value `verified_id` removed ([844c20f](https://github.com/didit-protocol/sdk-php/commit/844c20fd43e0847d6eb431b316532737a31c5826))
* **spec:** `sessions.signatures.resend()` (`POST /v3/session/{sessionId}/signatures/{nodeId}/signers/{signerId}/resend/`): response `signatures[].signer.name_source`: enum value `verified_id` removed ([844c20f](https://github.com/didit-protocol/sdk-php/commit/844c20fd43e0847d6eb431b316532737a31c5826))
* **spec:** `sessions.signatures.validate()` (`POST /v3/session/{sessionId}/signatures/{nodeId}/validate/`): response `signatures[].signer.name_source`: enum value `verified_id` removed ([844c20f](https://github.com/didit-protocol/sdk-php/commit/844c20fd43e0847d6eb431b316532737a31c5826))
* **spec:** `sessions.signatures.void()` (`POST /v3/session/{sessionId}/signatures/{nodeId}/void/`): response `signatures[].signer.name_source`: enum value `verified_id` removed ([844c20f](https://github.com/didit-protocol/sdk-php/commit/844c20fd43e0847d6eb431b316532737a31c5826))


### Features

* **spec:** sync API spec 2026-12-22 ([844c20f](https://github.com/didit-protocol/sdk-php/commit/844c20fd43e0847d6eb431b316532737a31c5826))

## [2.75.0](https://github.com/didit-protocol/sdk-php/compare/v2.74.0...v2.75.0) (2026-12-22)


### Features

* **spec:** sync API spec 2026-12-22 ([45c3811](https://github.com/didit-protocol/sdk-php/commit/45c3811edcfce007b325063b2b024c675c26a17b))

## [2.74.0](https://github.com/didit-protocol/sdk-php/compare/v2.73.0...v2.74.0) (2026-12-21)


### API changes that can break typed code

* **spec:** `sessions.import_shared()` (`POST /v3/session/import-shared/`): response `signatures[].documents[].fields[].role`: can now be null ([c6a316a](https://github.com/didit-protocol/sdk-php/commit/c6a316a79373f8b7ca26cc227962dbbf5e092056))
* **spec:** `sessions.retrieve_decision()` (`GET /v3/session/{sessionId}/decision/`): response `signatures[].documents[].fields[].role`: can now be null ([c6a316a](https://github.com/didit-protocol/sdk-php/commit/c6a316a79373f8b7ca26cc227962dbbf5e092056))
* **spec:** `sessions.signatures.validate()` (`POST /v3/session/{sessionId}/signatures/{nodeId}/validate/`): response `signatures[].documents[].fields[].role`: can now be null ([c6a316a](https://github.com/didit-protocol/sdk-php/commit/c6a316a79373f8b7ca26cc227962dbbf5e092056))


### Features

* **spec:** sync API spec 2026-12-21 ([c6a316a](https://github.com/didit-protocol/sdk-php/commit/c6a316a79373f8b7ca26cc227962dbbf5e092056))

## [2.73.0](https://github.com/didit-protocol/sdk-php/compare/v2.72.0...v2.73.0) (2026-12-21)


### Features

* **spec:** sync API spec 2026-12-21 ([43b32cf](https://github.com/didit-protocol/sdk-php/commit/43b32cfe5a37574561f6a1a38b01d2d9b0b40cf2))

## [2.72.0](https://github.com/didit-protocol/sdk-php/compare/v2.71.0...v2.72.0) (2026-12-21)


### Features

* **spec:** sync API spec 2026-12-21 ([56fbd4c](https://github.com/didit-protocol/sdk-php/commit/56fbd4c1e325662c1d9fa1b289d4f90ee6c02b81))

## [2.71.0](https://github.com/didit-protocol/sdk-php/compare/v2.70.0...v2.71.0) (2026-12-21)


### Features

* **spec:** sync API spec 2026-12-21 ([1b113c2](https://github.com/didit-protocol/sdk-php/commit/1b113c2dfd55ccb22459a14f46a087981e2e40e7))

## [2.70.0](https://github.com/didit-protocol/sdk-php/compare/v2.69.0...v2.70.0) (2026-12-20)


### API changes that can break typed code

* **spec:** `pricing.bank_verification_country_coverage()` (`GET /v3/organization/bank-verification-coverage/{country}/`): response `banks[].logo_url`: can now be null ([e176b9d](https://github.com/didit-protocol/sdk-php/commit/e176b9dc0fae3cfb78a22c8b249b3c4b03ec6664))


### Features

* **spec:** sync API spec 2026-12-20 ([e176b9d](https://github.com/didit-protocol/sdk-php/commit/e176b9dc0fae3cfb78a22c8b249b3c4b03ec6664))

## [2.69.0](https://github.com/didit-protocol/sdk-php/compare/v2.68.0...v2.69.0) (2026-12-20)


### API changes that can break typed code

* **spec:** `sessions.import_shared()` (`POST /v3/session/import-shared/`): response `face_matches[].source_image`: can now be null ([2ab82cc](https://github.com/didit-protocol/sdk-php/commit/2ab82cc9dc7bbf86270b5cff2c908acf85c49583))
* **spec:** `sessions.retrieve_decision()` (`GET /v3/session/{sessionId}/decision/`): response `face_matches[].source_image`: can now be null ([2ab82cc](https://github.com/didit-protocol/sdk-php/commit/2ab82cc9dc7bbf86270b5cff2c908acf85c49583))


### Features

* **spec:** sync API spec 2026-12-20 ([2ab82cc](https://github.com/didit-protocol/sdk-php/commit/2ab82cc9dc7bbf86270b5cff2c908acf85c49583))

## [2.68.0](https://github.com/didit-protocol/sdk-php/compare/v2.67.0...v2.68.0) (2026-12-20)


### Features

* **spec:** sync API spec 2026-12-20 ([5a6fe2e](https://github.com/didit-protocol/sdk-php/commit/5a6fe2ecf7b6d4a11125f8b70ee1f84630c2c1ad))

## [2.67.0](https://github.com/didit-protocol/sdk-php/compare/v2.66.0...v2.67.0) (2026-12-20)


### Features

* **spec:** sync API spec 2026-12-20 ([d6b83a1](https://github.com/didit-protocol/sdk-php/commit/d6b83a1285f4b56bbbc44b505f1a556b07e9c94a))

## [2.66.0](https://github.com/didit-protocol/sdk-php/compare/v2.65.0...v2.66.0) (2026-12-20)


### API changes that can break typed code

* **spec:** `sessions.import_shared()` (`POST /v3/session/import-shared/`): response `liveness_checks[].video_url`: can now be null ([ac5e582](https://github.com/didit-protocol/sdk-php/commit/ac5e5826aa4b6b5230cb9468138f6bb6d4517eac))
* **spec:** `sessions.retrieve_decision()` (`GET /v3/session/{sessionId}/decision/`): response `liveness_checks[].video_url`: can now be null ([ac5e582](https://github.com/didit-protocol/sdk-php/commit/ac5e5826aa4b6b5230cb9468138f6bb6d4517eac))


### Features

* **spec:** sync API spec 2026-12-20 ([ac5e582](https://github.com/didit-protocol/sdk-php/commit/ac5e5826aa4b6b5230cb9468138f6bb6d4517eac))
* **spec:** sync API spec 2026-12-20 ([543ed6b](https://github.com/didit-protocol/sdk-php/commit/543ed6ba1909977b728cad56d9312bba0f0913ab))

## [2.65.0](https://github.com/didit-protocol/sdk-php/compare/v2.64.0...v2.65.0) (2026-12-19)


### Features

* **spec:** sync API spec 2026-12-19 ([899a928](https://github.com/didit-protocol/sdk-php/commit/899a92860edc2bdd7dc73b13cf4fc8ce989e2887))

## [2.64.0](https://github.com/didit-protocol/sdk-php/compare/v2.63.0...v2.64.0) (2026-12-19)


### Features

* **spec:** sync API spec 2026-12-19 ([9385834](https://github.com/didit-protocol/sdk-php/commit/9385834ce5927ccef8c8a118de5d221b843b2451))

## [2.63.0](https://github.com/didit-protocol/sdk-php/compare/v2.62.0...v2.63.0) (2026-12-18)


### Features

* **spec:** sync API spec 2026-12-18 ([67e5499](https://github.com/didit-protocol/sdk-php/commit/67e54995b0b163eba3163bca546e9469fe700b6c))

## [2.62.0](https://github.com/didit-protocol/sdk-php/compare/v2.61.0...v2.62.0) (2026-12-17)


### Features

* **webhooks:** read connection_ids from bank.link events ([6ffd94b](https://github.com/didit-protocol/sdk-php/commit/6ffd94b6529ce41d494cb8b128ec0fd741091517))

## [2.61.0](https://github.com/didit-protocol/sdk-php/compare/v2.60.0...v2.61.0) (2026-12-17)


### Features

* **spec:** sync API spec 2026-12-17 ([4122565](https://github.com/didit-protocol/sdk-php/commit/41225656c9be33f4244f6cd97fdd55907210731b))

## [2.60.0](https://github.com/didit-protocol/sdk-php/compare/v2.59.0...v2.60.0) (2026-12-17)


### Features

* **spec:** sync API spec 2026-12-17 ([5b6c8e4](https://github.com/didit-protocol/sdk-php/commit/5b6c8e4a8dc794c9ff518c83e203ee46d00bed8a))

## [2.59.0](https://github.com/didit-protocol/sdk-php/compare/v2.58.0...v2.59.0) (2026-12-16)


### Features

* **spec:** sync API spec 2026-12-16 ([e7a34c2](https://github.com/didit-protocol/sdk-php/commit/e7a34c2437205d1c2c875d895cba8c6caf116cda))

## [2.58.0](https://github.com/didit-protocol/sdk-php/compare/v2.57.0...v2.58.0) (2026-12-16)


### Features

* **spec:** sync API spec 2026-12-16 ([ce35ea4](https://github.com/didit-protocol/sdk-php/commit/ce35ea453f9fd67c983bd186afde1282bff79440))

## [2.57.0](https://github.com/didit-protocol/sdk-php/compare/v2.56.0...v2.57.0) (2026-12-12)


### Features

* **spec:** sync API spec 2026-12-12 ([601a366](https://github.com/didit-protocol/sdk-php/commit/601a366f098928ea558e6120d37fd715e9a01cdf))

## [2.56.0](https://github.com/didit-protocol/sdk-php/compare/v2.55.0...v2.56.0) (2026-12-12)


### Features

* **spec:** sync API spec 2026-12-12 ([7db770f](https://github.com/didit-protocol/sdk-php/commit/7db770f7f1ce718a3e201339da0ef94cc305da1e))

## [2.55.0](https://github.com/didit-protocol/sdk-php/compare/v2.54.0...v2.55.0) (2026-12-11)


### Features

* **spec:** sync API spec 2026-12-11 ([868760f](https://github.com/didit-protocol/sdk-php/commit/868760f65c5b43267b01ac17e2c898260aac5b93))

## [2.54.0](https://github.com/didit-protocol/sdk-php/compare/v2.53.0...v2.54.0) (2026-12-08)


### Features

* **spec:** sync API spec 2026-12-08 ([7205005](https://github.com/didit-protocol/sdk-php/commit/72050059559f50fb58c7a0af8f865a6ac8f8a9c1))

## [2.53.0](https://github.com/didit-protocol/sdk-php/compare/v2.52.0...v2.53.0) (2026-12-06)


### Features

* **spec:** sync API spec 2026-12-06 ([6f11bc2](https://github.com/didit-protocol/sdk-php/commit/6f11bc250304ade59fea4803dd01d2d1c6810ad4))

## [2.52.0](https://github.com/didit-protocol/sdk-php/compare/v2.51.0...v2.52.0) (2026-12-06)


### Features

* **spec:** sync API spec 2026-12-06 ([592ad4b](https://github.com/didit-protocol/sdk-php/commit/592ad4b01abf870189071c96d435bdaaebb74301))

## [2.51.0](https://github.com/didit-protocol/sdk-php/compare/v2.50.0...v2.51.0) (2026-12-06)


### Features

* **spec:** sync API spec 2026-12-06 ([9fbd56b](https://github.com/didit-protocol/sdk-php/commit/9fbd56b54f6897a90c5e3f0292d036eb856cb349))

## [2.50.0](https://github.com/didit-protocol/sdk-php/compare/v2.49.0...v2.50.0) (2026-12-01)


### Features

* **spec:** sync API spec 2026-12-01 ([e4a8f12](https://github.com/didit-protocol/sdk-php/commit/e4a8f12274597818b2d52387879bed4fa7ecfc26))

## [2.49.0](https://github.com/didit-protocol/sdk-php/compare/v2.48.0...v2.49.0) (2026-11-30)


### Features

* **spec:** sync API spec 2026-11-30 ([5e69d5a](https://github.com/didit-protocol/sdk-php/commit/5e69d5affcc494f488037ee8ac693d7f5e58902d))

## [2.48.0](https://github.com/didit-protocol/sdk-php/compare/v2.47.0...v2.48.0) (2026-11-29)


### Features

* **spec:** sync API spec 2026-11-29 ([3dd9f4a](https://github.com/didit-protocol/sdk-php/commit/3dd9f4a08cb6878f191cbb6f845334e9679e6ee1))

## [2.47.0](https://github.com/didit-protocol/sdk-php/compare/v2.46.0...v2.47.0) (2026-11-28)


### Features

* **spec:** sync API spec 2026-11-28 ([5c054e2](https://github.com/didit-protocol/sdk-php/commit/5c054e2265f9391630b6adbeff4a6b15b188ab2b))

## [2.46.0](https://github.com/didit-protocol/sdk-php/compare/v2.45.0...v2.46.0) (2026-11-28)


### Features

* **spec:** sync API spec 2026-11-28 ([81ba15c](https://github.com/didit-protocol/sdk-php/commit/81ba15c7e8f4801c018a993eec4a885a7fd4c274))

## [2.45.0](https://github.com/didit-protocol/sdk-php/compare/v2.44.0...v2.45.0) (2026-11-28)


### Features

* **spec:** sync API spec 2026-11-28 ([bfae070](https://github.com/didit-protocol/sdk-php/commit/bfae070d2bbd2c0eaaa7c28c3edd59334c09bc8f))

## [2.44.0](https://github.com/didit-protocol/sdk-php/compare/v2.43.0...v2.44.0) (2026-11-27)


### Features

* **spec:** sync API spec 2026-11-27 ([1750f35](https://github.com/didit-protocol/sdk-php/commit/1750f355ea2e33a1bd905610509da41a69f43444))

## [2.43.0](https://github.com/didit-protocol/sdk-php/compare/v2.42.0...v2.43.0) (2026-11-26)


### Features

* **spec:** sync API spec 2026-11-26 ([e74ce65](https://github.com/didit-protocol/sdk-php/commit/e74ce65ba273c8e23fea23ef001de9d4a6b30aeb))

## [2.42.0](https://github.com/didit-protocol/sdk-php/compare/v2.41.0...v2.42.0) (2026-11-26)


### Features

* **webhooks:** Bank link and connection event fields (renews_connection_id, status_reason, ends_at, unpaid) in the hand-written webhook events [sdk-php] ([#179](https://github.com/didit-protocol/sdk-php/issues/179)) ([d5121e2](https://github.com/didit-protocol/sdk-php/commit/d5121e27d8357335a181f13290417dcaffa87479))

## [2.41.0](https://github.com/didit-protocol/sdk-php/compare/v2.40.0...v2.41.0) (2026-11-25)


### API changes that can break typed code

* **spec:** `sandbox.list_scenarios()` (`GET /v1/sandbox/scenarios/`): response `sample_identity.documents[].document_name`: removed ([2ff29ca](https://github.com/didit-protocol/sdk-php/commit/2ff29cab2256cde9c8bc22c0de5c452fb7e67df3))
* **spec:** `sessions.batch_delete()` (`POST /v3/sessions/delete/`): request body `filter_document_name`: removed ([2ff29ca](https://github.com/didit-protocol/sdk-php/commit/2ff29cab2256cde9c8bc22c0de5c452fb7e67df3))
* **spec:** `sessions.list()` (`GET /v3/sessions/`): query parameter `document_name`: removed ([2ff29ca](https://github.com/didit-protocol/sdk-php/commit/2ff29cab2256cde9c8bc22c0de5c452fb7e67df3))


### Features

* **spec:** sync API spec 2026-11-25 ([2ff29ca](https://github.com/didit-protocol/sdk-php/commit/2ff29cab2256cde9c8bc22c0de5c452fb7e67df3))

## [2.40.0](https://github.com/didit-protocol/sdk-php/compare/v2.39.0...v2.40.0) (2026-11-25)


### Features

* **spec:** sync API spec 2026-11-25 ([eb2ab03](https://github.com/didit-protocol/sdk-php/commit/eb2ab035e5da084ab6509f9b5d74b5190b19bcc9))

## [2.39.0](https://github.com/didit-protocol/sdk-php/compare/v2.38.0...v2.39.0) (2026-11-25)


### Features

* **spec:** sync API spec 2026-11-25 ([0cccb26](https://github.com/didit-protocol/sdk-php/commit/0cccb266b03daaa67fdecbac13d59edb873178fd))

## [2.38.0](https://github.com/didit-protocol/sdk-php/compare/v2.37.0...v2.38.0) (2026-11-25)


### Features

* **spec:** sync API spec 2026-11-25 ([7a1ea18](https://github.com/didit-protocol/sdk-php/commit/7a1ea18b95d8e61b3868dd817f67a738e3a7a64d))

## [2.37.0](https://github.com/didit-protocol/sdk-php/compare/v2.36.0...v2.37.0) (2026-11-25)


### Features

* **spec:** sync API spec 2026-11-25 ([909e47d](https://github.com/didit-protocol/sdk-php/commit/909e47d5466c102247b1b98fd6fd4a1eb3fc54ce))

## [2.36.0](https://github.com/didit-protocol/sdk-php/compare/v2.35.0...v2.36.0) (2026-11-25)


### Features

* **spec:** sync API spec 2026-11-25 ([e4b1d6a](https://github.com/didit-protocol/sdk-php/commit/e4b1d6a95fe4021e36d7b27d7449e936e7048358))

## [2.35.0](https://github.com/didit-protocol/sdk-php/compare/v2.34.0...v2.35.0) (2026-11-25)


### Features

* **spec:** sync API spec 2026-11-25 ([6dcd9bc](https://github.com/didit-protocol/sdk-php/commit/6dcd9bc3d398ab39874305bce4b373858f6fd7a3))

## [2.34.0](https://github.com/didit-protocol/sdk-php/compare/v2.33.0...v2.34.0) (2026-11-24)


### Features

* **spec:** sync API spec 2026-11-24 ([9853373](https://github.com/didit-protocol/sdk-php/commit/9853373e3f0d26eb8d07a6509a607dddeb75596e))

## [2.33.0](https://github.com/didit-protocol/sdk-php/compare/v2.32.0...v2.33.0) (2026-11-24)


### Features

* **spec:** sync API spec 2026-11-24 ([ab19522](https://github.com/didit-protocol/sdk-php/commit/ab19522906391b0ef6be95239fef612a65038521))

## [2.32.0](https://github.com/didit-protocol/sdk-php/compare/v2.31.0...v2.32.0) (2026-11-24)


### Features

* **spec:** sync API spec 2026-11-24 ([1ca726c](https://github.com/didit-protocol/sdk-php/commit/1ca726cc7401b4040e5ac5185c24541ba056ac19))

## [2.31.0](https://github.com/didit-protocol/sdk-php/compare/v2.30.0...v2.31.0) (2026-11-24)


### Features

* **spec:** sync API spec 2026-11-24 ([6be52fc](https://github.com/didit-protocol/sdk-php/commit/6be52fc13d9794acf8f786015c99ab26a6658183))

## [2.30.0](https://github.com/didit-protocol/sdk-php/compare/v2.29.0...v2.30.0) (2026-11-24)


### API changes that can break typed code

* **spec:** `phone.check_code()` (`POST /v3/phone/check/`): request body `code`: now required ([f048bf6](https://github.com/didit-protocol/sdk-php/commit/f048bf64f6bfbafa9bda12e278d5a4f19a10a048))
* **spec:** `phone.check_code()` (`POST /v3/phone/check/`): request body `phone_number`: now required ([f048bf6](https://github.com/didit-protocol/sdk-php/commit/f048bf64f6bfbafa9bda12e278d5a4f19a10a048))
* **spec:** `phone.check_code()` (`POST /v3/phone/check/`): request body: type changed from any or any to object ([f048bf6](https://github.com/didit-protocol/sdk-php/commit/f048bf64f6bfbafa9bda12e278d5a4f19a10a048))
* **spec:** `phone.check_code()` (`POST /v3/phone/check/`): request body: type changed from any to object ([f048bf6](https://github.com/didit-protocol/sdk-php/commit/f048bf64f6bfbafa9bda12e278d5a4f19a10a048))
* **spec:** `phone.check_code()` (`POST /v3/phone/check/`): response `status`: no longer required ([f048bf6](https://github.com/didit-protocol/sdk-php/commit/f048bf64f6bfbafa9bda12e278d5a4f19a10a048))
* **spec:** `phone.check_code()` (`POST /v3/phone/check/`): response: type changed from object or object to object ([f048bf6](https://github.com/didit-protocol/sdk-php/commit/f048bf64f6bfbafa9bda12e278d5a4f19a10a048))
* **spec:** `phone.factors.create()` (`POST /v3/phone/factors/`): response `status`: enum value `disabled` removed ([f048bf6](https://github.com/didit-protocol/sdk-php/commit/f048bf64f6bfbafa9bda12e278d5a4f19a10a048))
* **spec:** `phone.factors.create()` (`POST /v3/phone/factors/`): response `status`: enum value `verified` removed ([f048bf6](https://github.com/didit-protocol/sdk-php/commit/f048bf64f6bfbafa9bda12e278d5a4f19a10a048))
* **spec:** `phone.network.registrations.create()` (`POST /v3/phone/network/registrations/`): response `test_numbers[].test_access`: removed ([f048bf6](https://github.com/didit-protocol/sdk-php/commit/f048bf64f6bfbafa9bda12e278d5a4f19a10a048))
* **spec:** `phone.network.registrations.create()` (`POST /v3/phone/network/registrations/`): response `test_numbers[].verification_id`: removed ([f048bf6](https://github.com/didit-protocol/sdk-php/commit/f048bf64f6bfbafa9bda12e278d5a4f19a10a048))
* **spec:** `phone.network.registrations.retrieve()` (`GET /v3/phone/network/registrations/{registration_id}/`): response `test_numbers[].test_access`: removed ([f048bf6](https://github.com/didit-protocol/sdk-php/commit/f048bf64f6bfbafa9bda12e278d5a4f19a10a048))
* **spec:** `phone.network.registrations.retrieve()` (`GET /v3/phone/network/registrations/{registration_id}/`): response `test_numbers[].verification_id`: removed ([f048bf6](https://github.com/didit-protocol/sdk-php/commit/f048bf64f6bfbafa9bda12e278d5a4f19a10a048))
* **spec:** `phone.network.registrations.test_numbers.create()` (`POST /v3/phone/network/registrations/{registration_id}/test-numbers/`): response `status`: enum value `verified` removed ([f048bf6](https://github.com/didit-protocol/sdk-php/commit/f048bf64f6bfbafa9bda12e278d5a4f19a10a048))
* **spec:** `phone.sdk_keys.rotate()` (`POST /v3/phone/sdk-keys/{key_id}/rotate/`): response `status`: enum value `expiring` removed ([f048bf6](https://github.com/didit-protocol/sdk-php/commit/f048bf64f6bfbafa9bda12e278d5a4f19a10a048))
* **spec:** `phone.sdk_keys.rotate()` (`POST /v3/phone/sdk-keys/{key_id}/rotate/`): response `status`: enum value `revoked` removed ([f048bf6](https://github.com/didit-protocol/sdk-php/commit/f048bf64f6bfbafa9bda12e278d5a4f19a10a048))
* **spec:** `phone.silent.eligibility()` (`POST /v3/phone/silent/eligibility/`): response `country`: can now be null ([f048bf6](https://github.com/didit-protocol/sdk-php/commit/f048bf64f6bfbafa9bda12e278d5a4f19a10a048))


### Features

* **spec:** sync API spec 2026-11-24 ([f048bf6](https://github.com/didit-protocol/sdk-php/commit/f048bf64f6bfbafa9bda12e278d5a4f19a10a048))


### Bug Fixes

* **codegen:** messages-&gt;send() takes and sends its request body ([b7e7eab](https://github.com/didit-protocol/sdk-php/commit/b7e7eab67a227a407680005febdd8cd3507f9362))

## [2.29.0](https://github.com/didit-protocol/sdk-php/compare/v2.28.0...v2.29.0) (2026-11-23)


### Features

* **spec:** sync API spec 2026-11-23 ([aa2ba83](https://github.com/didit-protocol/sdk-php/commit/aa2ba837aac2cee42225a8e4d9303c6ba323c923))

## [2.28.0](https://github.com/didit-protocol/sdk-php/compare/v2.27.0...v2.28.0) (2026-11-23)


### API changes that can break typed code

* **spec:** `phone.check_code()` (`POST /v3/phone/check/`): request body `(anyOf 1)`: type changed from object to any ([2110854](https://github.com/didit-protocol/sdk-php/commit/211085416967b9b6b2eff399d4aa5baf9707f775))


### Features

* **spec:** sync API spec 2026-11-23 ([2110854](https://github.com/didit-protocol/sdk-php/commit/211085416967b9b6b2eff399d4aa5baf9707f775))

## [2.27.0](https://github.com/didit-protocol/sdk-php/compare/v2.26.0...v2.27.0) (2026-11-23)


### Features

* **spec:** sync API spec 2026-11-23 ([3c041f3](https://github.com/didit-protocol/sdk-php/commit/3c041f31c46b5b9fed9802fc625168f9db523534))

## [2.26.0](https://github.com/didit-protocol/sdk-php/compare/v2.25.0...v2.26.0) (2026-11-23)


### Features

* **spec:** sync API spec 2026-11-23 ([a1af5fe](https://github.com/didit-protocol/sdk-php/commit/a1af5fe20ff74a8d0116a13f9ac5138c9539f75d))

## [2.25.0](https://github.com/didit-protocol/sdk-php/compare/v2.24.0...v2.25.0) (2026-11-23)


### Features

* **spec:** sync API spec 2026-11-23 ([572b329](https://github.com/didit-protocol/sdk-php/commit/572b329283244fd3e683ccefbc607b5ec817efe0))

## [2.24.0](https://github.com/didit-protocol/sdk-php/compare/v2.23.0...v2.24.0) (2026-11-23)


### Features

* **spec:** sync API spec 2026-11-23 ([c1954ce](https://github.com/didit-protocol/sdk-php/commit/c1954ce3f7db097b120060f05dce48c1747a4bd0))

## [2.23.0](https://github.com/didit-protocol/sdk-php/compare/v2.22.0...v2.23.0) (2026-11-23)


### Features

* **bank:** Bank data operations and typed bank.* webhook events ([#101](https://github.com/didit-protocol/sdk-php/issues/101)) ([fbb20ec](https://github.com/didit-protocol/sdk-php/commit/fbb20ecea13ef98511cde3f3cbd44f0e6dc604ed))

## [2.22.0](https://github.com/didit-protocol/sdk-php/compare/v2.21.0...v2.22.0) (2026-11-22)


### Features

* **spec:** sync API spec 2026-11-22 ([916d482](https://github.com/didit-protocol/sdk-php/commit/916d482049694273612b983f90fa39e52da181c1))

## [2.21.0](https://github.com/didit-protocol/sdk-php/compare/v2.20.0...v2.21.0) (2026-11-22)


### Features

* **spec:** sync API spec 2026-11-22 ([ed98671](https://github.com/didit-protocol/sdk-php/commit/ed98671c89f3a430c16619841bafd1d214e2b2ca))

## [2.20.0](https://github.com/didit-protocol/sdk-php/compare/v2.19.0...v2.20.0) (2026-11-21)


### Features

* **spec:** sync API spec 2026-11-21 ([0f8a3f7](https://github.com/didit-protocol/sdk-php/commit/0f8a3f78a3e7589b2324a90985e615ba350cecc9))

## [2.19.0](https://github.com/didit-protocol/sdk-php/compare/v2.18.0...v2.19.0) (2026-11-21)


### Features

* **spec:** sync API spec 2026-11-21 ([ae30674](https://github.com/didit-protocol/sdk-php/commit/ae306741c6b323dac779439f465b50984d4ef318))

## [2.18.0](https://github.com/didit-protocol/sdk-php/compare/v2.17.0...v2.18.0) (2026-11-21)


### Features

* **spec:** sync API spec 2026-11-21 ([42c6f9a](https://github.com/didit-protocol/sdk-php/commit/42c6f9a2b8f450405b3382f84751bac0f68afc3e))

## [2.17.0](https://github.com/didit-protocol/sdk-php/compare/v2.16.0...v2.17.0) (2026-11-20)


### Features

* **spec:** sync API spec 2026-11-20 ([54d5368](https://github.com/didit-protocol/sdk-php/commit/54d5368e3d7fd2e162aebd788d2ba62165bca06f))

## [2.16.0](https://github.com/didit-protocol/sdk-php/compare/v2.15.0...v2.16.0) (2026-11-19)


### Features

* **spec:** sync API spec 2026-11-19 ([2b66b99](https://github.com/didit-protocol/sdk-php/commit/2b66b9968e17fa03347fdc1811c545c93e2e097f))

## [2.15.0](https://github.com/didit-protocol/sdk-php/compare/v2.14.0...v2.15.0) (2026-11-19)


### Features

* **spec:** sync API spec 2026-11-16 ([12b2a9f](https://github.com/didit-protocol/sdk-php/commit/12b2a9f2143c10f689a0542dbc2f77c1c4377cac))
* **spec:** sync API spec 2026-11-17 ([a0beaee](https://github.com/didit-protocol/sdk-php/commit/a0beaeef10be208a022ea0c4ee66e0ece898fe9d))
* **spec:** sync API spec 2026-11-19 ([3c655a7](https://github.com/didit-protocol/sdk-php/commit/3c655a7d538eab221492fbc2643dbd5ca303350a))

## [2.14.0](https://github.com/didit-protocol/sdk-php/compare/v2.13.1...v2.14.0) (2026-11-14)


### Features

* **spec:** sync API spec 2026-11-14 ([20ca0e9](https://github.com/didit-protocol/sdk-php/commit/20ca0e9b6b96c013c2d4e7fec48f2b1012de0ad5))


### Bug Fixes

* an idempotency key neither starts nor ends with a space ([#72](https://github.com/didit-protocol/sdk-php/issues/72)) ([4de3a08](https://github.com/didit-protocol/sdk-php/commit/4de3a0856f0338ddf5e6ff70ca6e4140e418be2d))

## [2.13.1](https://github.com/didit-protocol/sdk-php/compare/v2.13.0...v2.13.1) (2026-11-14)


### Bug Fixes

* **codegen:** skip the Idempotency-Key header except on the 28 operations that published it; refuse a non-ASCII key ([#70](https://github.com/didit-protocol/sdk-php/issues/70)) ([eb66111](https://github.com/didit-protocol/sdk-php/commit/eb66111f48eacc40e9397d93a42d61e0c32b51c5))

## [2.13.0](https://github.com/didit-protocol/sdk-php/compare/v2.12.0...v2.13.0) (2026-11-14)


### Features

* per-request idempotency key ([#58](https://github.com/didit-protocol/sdk-php/issues/58)) ([56ead26](https://github.com/didit-protocol/sdk-php/commit/56ead263e49c55574db7fe7889d70e7c123600d7))

## [2.12.0](https://github.com/didit-protocol/sdk-php/compare/v2.11.0...v2.12.0) (2026-11-14)


### Features

* **spec:** sync API spec 2026-11-14 ([8eefefb](https://github.com/didit-protocol/sdk-php/commit/8eefefbaabb372f45197a1dd16a790b211380096))

## [2.11.0](https://github.com/didit-protocol/sdk-php/compare/v2.10.0...v2.11.0) (2026-11-14)


### API changes that can break typed code

* **spec:** `travel_rule.networks.retrieve()` (`GET /v3/travel-rule/networks/`): response `networks.gtr.connected`: can now be null ([e9779a0](https://github.com/didit-protocol/sdk-php/commit/e9779a0db0cbfcb198f3fd02d239811535c30189))
* **spec:** `travel_rule.networks.retrieve()` (`GET /v3/travel-rule/networks/`): response `networks.gtr.platform_available`: can now be null ([e9779a0](https://github.com/didit-protocol/sdk-php/commit/e9779a0db0cbfcb198f3fd02d239811535c30189))
* **spec:** `travel_rule.networks.retrieve()` (`GET /v3/travel-rule/networks/`): response `networks.gtr.reason`: can now be null ([e9779a0](https://github.com/didit-protocol/sdk-php/commit/e9779a0db0cbfcb198f3fd02d239811535c30189))
* **spec:** `travel_rule.networks.retrieve()` (`GET /v3/travel-rule/networks/`): response `networks.gtr.routed_30d`: can now be null ([e9779a0](https://github.com/didit-protocol/sdk-php/commit/e9779a0db0cbfcb198f3fd02d239811535c30189))
* **spec:** `travel_rule.networks.retrieve()` (`GET /v3/travel-rule/networks/`): response `networks.gtr.state`: can now be null ([e9779a0](https://github.com/didit-protocol/sdk-php/commit/e9779a0db0cbfcb198f3fd02d239811535c30189))
* **spec:** `travel_rule.networks.retrieve()` (`GET /v3/travel-rule/networks/`): response `networks.gtr.vasps_reachable`: can now be null ([e9779a0](https://github.com/didit-protocol/sdk-php/commit/e9779a0db0cbfcb198f3fd02d239811535c30189))
* **spec:** `travel_rule.networks.retrieve()` (`GET /v3/travel-rule/networks/`): response `networks.sygna.connected`: can now be null ([e9779a0](https://github.com/didit-protocol/sdk-php/commit/e9779a0db0cbfcb198f3fd02d239811535c30189))
* **spec:** `travel_rule.networks.retrieve()` (`GET /v3/travel-rule/networks/`): response `networks.sygna.platform_available`: can now be null ([e9779a0](https://github.com/didit-protocol/sdk-php/commit/e9779a0db0cbfcb198f3fd02d239811535c30189))
* **spec:** `travel_rule.networks.retrieve()` (`GET /v3/travel-rule/networks/`): response `networks.sygna.reason`: can now be null ([e9779a0](https://github.com/didit-protocol/sdk-php/commit/e9779a0db0cbfcb198f3fd02d239811535c30189))
* **spec:** `travel_rule.networks.retrieve()` (`GET /v3/travel-rule/networks/`): response `networks.sygna.routed_30d`: can now be null ([e9779a0](https://github.com/didit-protocol/sdk-php/commit/e9779a0db0cbfcb198f3fd02d239811535c30189))
* **spec:** `travel_rule.networks.retrieve()` (`GET /v3/travel-rule/networks/`): response `networks.sygna.state`: can now be null ([e9779a0](https://github.com/didit-protocol/sdk-php/commit/e9779a0db0cbfcb198f3fd02d239811535c30189))
* **spec:** `travel_rule.networks.retrieve()` (`GET /v3/travel-rule/networks/`): response `networks.sygna.vasps_reachable`: can now be null ([e9779a0](https://github.com/didit-protocol/sdk-php/commit/e9779a0db0cbfcb198f3fd02d239811535c30189))
* **spec:** `travel_rule.networks.retrieve()` (`GET /v3/travel-rule/networks/`): response `networks.trust.connected`: can now be null ([e9779a0](https://github.com/didit-protocol/sdk-php/commit/e9779a0db0cbfcb198f3fd02d239811535c30189))
* **spec:** `travel_rule.networks.retrieve()` (`GET /v3/travel-rule/networks/`): response `networks.trust.platform_available`: can now be null ([e9779a0](https://github.com/didit-protocol/sdk-php/commit/e9779a0db0cbfcb198f3fd02d239811535c30189))
* **spec:** `travel_rule.networks.retrieve()` (`GET /v3/travel-rule/networks/`): response `networks.trust.reason`: can now be null ([e9779a0](https://github.com/didit-protocol/sdk-php/commit/e9779a0db0cbfcb198f3fd02d239811535c30189))
* **spec:** `travel_rule.networks.retrieve()` (`GET /v3/travel-rule/networks/`): response `networks.trust.routed_30d`: can now be null ([e9779a0](https://github.com/didit-protocol/sdk-php/commit/e9779a0db0cbfcb198f3fd02d239811535c30189))
* **spec:** `travel_rule.networks.retrieve()` (`GET /v3/travel-rule/networks/`): response `networks.trust.state`: can now be null ([e9779a0](https://github.com/didit-protocol/sdk-php/commit/e9779a0db0cbfcb198f3fd02d239811535c30189))
* **spec:** `travel_rule.networks.retrieve()` (`GET /v3/travel-rule/networks/`): response `networks.trust.vasps_reachable`: can now be null ([e9779a0](https://github.com/didit-protocol/sdk-php/commit/e9779a0db0cbfcb198f3fd02d239811535c30189))
* **spec:** `travel_rule.networks.retrieve()` (`GET /v3/travel-rule/networks/`): response `networks.verifyvasp.connected`: can now be null ([e9779a0](https://github.com/didit-protocol/sdk-php/commit/e9779a0db0cbfcb198f3fd02d239811535c30189))
* **spec:** `travel_rule.networks.retrieve()` (`GET /v3/travel-rule/networks/`): response `networks.verifyvasp.platform_available`: can now be null ([e9779a0](https://github.com/didit-protocol/sdk-php/commit/e9779a0db0cbfcb198f3fd02d239811535c30189))
* **spec:** `travel_rule.networks.retrieve()` (`GET /v3/travel-rule/networks/`): response `networks.verifyvasp.reason`: can now be null ([e9779a0](https://github.com/didit-protocol/sdk-php/commit/e9779a0db0cbfcb198f3fd02d239811535c30189))
* **spec:** `travel_rule.networks.retrieve()` (`GET /v3/travel-rule/networks/`): response `networks.verifyvasp.routed_30d`: can now be null ([e9779a0](https://github.com/didit-protocol/sdk-php/commit/e9779a0db0cbfcb198f3fd02d239811535c30189))
* **spec:** `travel_rule.networks.retrieve()` (`GET /v3/travel-rule/networks/`): response `networks.verifyvasp.state`: can now be null ([e9779a0](https://github.com/didit-protocol/sdk-php/commit/e9779a0db0cbfcb198f3fd02d239811535c30189))
* **spec:** `travel_rule.networks.retrieve()` (`GET /v3/travel-rule/networks/`): response `networks.verifyvasp.vasps_reachable`: can now be null ([e9779a0](https://github.com/didit-protocol/sdk-php/commit/e9779a0db0cbfcb198f3fd02d239811535c30189))
* **spec:** `travel_rule.retrieve_settings()` (`GET /v3/travel-rule/settings/`): response `networks.gtr.connected`: can now be null ([e9779a0](https://github.com/didit-protocol/sdk-php/commit/e9779a0db0cbfcb198f3fd02d239811535c30189))
* **spec:** `travel_rule.retrieve_settings()` (`GET /v3/travel-rule/settings/`): response `networks.gtr.platform_available`: can now be null ([e9779a0](https://github.com/didit-protocol/sdk-php/commit/e9779a0db0cbfcb198f3fd02d239811535c30189))
* **spec:** `travel_rule.retrieve_settings()` (`GET /v3/travel-rule/settings/`): response `networks.gtr.reason`: can now be null ([e9779a0](https://github.com/didit-protocol/sdk-php/commit/e9779a0db0cbfcb198f3fd02d239811535c30189))
* **spec:** `travel_rule.retrieve_settings()` (`GET /v3/travel-rule/settings/`): response `networks.gtr.routed_30d`: can now be null ([e9779a0](https://github.com/didit-protocol/sdk-php/commit/e9779a0db0cbfcb198f3fd02d239811535c30189))
* **spec:** `travel_rule.retrieve_settings()` (`GET /v3/travel-rule/settings/`): response `networks.gtr.state`: can now be null ([e9779a0](https://github.com/didit-protocol/sdk-php/commit/e9779a0db0cbfcb198f3fd02d239811535c30189))
* **spec:** `travel_rule.retrieve_settings()` (`GET /v3/travel-rule/settings/`): response `networks.gtr.vasps_reachable`: can now be null ([e9779a0](https://github.com/didit-protocol/sdk-php/commit/e9779a0db0cbfcb198f3fd02d239811535c30189))
* **spec:** `travel_rule.retrieve_settings()` (`GET /v3/travel-rule/settings/`): response `networks.sygna.connected`: can now be null ([e9779a0](https://github.com/didit-protocol/sdk-php/commit/e9779a0db0cbfcb198f3fd02d239811535c30189))
* **spec:** `travel_rule.retrieve_settings()` (`GET /v3/travel-rule/settings/`): response `networks.sygna.platform_available`: can now be null ([e9779a0](https://github.com/didit-protocol/sdk-php/commit/e9779a0db0cbfcb198f3fd02d239811535c30189))
* **spec:** `travel_rule.retrieve_settings()` (`GET /v3/travel-rule/settings/`): response `networks.sygna.reason`: can now be null ([e9779a0](https://github.com/didit-protocol/sdk-php/commit/e9779a0db0cbfcb198f3fd02d239811535c30189))
* **spec:** `travel_rule.retrieve_settings()` (`GET /v3/travel-rule/settings/`): response `networks.sygna.routed_30d`: can now be null ([e9779a0](https://github.com/didit-protocol/sdk-php/commit/e9779a0db0cbfcb198f3fd02d239811535c30189))
* **spec:** `travel_rule.retrieve_settings()` (`GET /v3/travel-rule/settings/`): response `networks.sygna.state`: can now be null ([e9779a0](https://github.com/didit-protocol/sdk-php/commit/e9779a0db0cbfcb198f3fd02d239811535c30189))
* **spec:** `travel_rule.retrieve_settings()` (`GET /v3/travel-rule/settings/`): response `networks.sygna.vasps_reachable`: can now be null ([e9779a0](https://github.com/didit-protocol/sdk-php/commit/e9779a0db0cbfcb198f3fd02d239811535c30189))
* **spec:** `travel_rule.retrieve_settings()` (`GET /v3/travel-rule/settings/`): response `networks.trust.connected`: can now be null ([e9779a0](https://github.com/didit-protocol/sdk-php/commit/e9779a0db0cbfcb198f3fd02d239811535c30189))
* **spec:** `travel_rule.retrieve_settings()` (`GET /v3/travel-rule/settings/`): response `networks.trust.platform_available`: can now be null ([e9779a0](https://github.com/didit-protocol/sdk-php/commit/e9779a0db0cbfcb198f3fd02d239811535c30189))
* **spec:** `travel_rule.retrieve_settings()` (`GET /v3/travel-rule/settings/`): response `networks.trust.reason`: can now be null ([e9779a0](https://github.com/didit-protocol/sdk-php/commit/e9779a0db0cbfcb198f3fd02d239811535c30189))
* **spec:** `travel_rule.retrieve_settings()` (`GET /v3/travel-rule/settings/`): response `networks.trust.routed_30d`: can now be null ([e9779a0](https://github.com/didit-protocol/sdk-php/commit/e9779a0db0cbfcb198f3fd02d239811535c30189))
* **spec:** `travel_rule.retrieve_settings()` (`GET /v3/travel-rule/settings/`): response `networks.trust.state`: can now be null ([e9779a0](https://github.com/didit-protocol/sdk-php/commit/e9779a0db0cbfcb198f3fd02d239811535c30189))
* **spec:** `travel_rule.retrieve_settings()` (`GET /v3/travel-rule/settings/`): response `networks.trust.vasps_reachable`: can now be null ([e9779a0](https://github.com/didit-protocol/sdk-php/commit/e9779a0db0cbfcb198f3fd02d239811535c30189))
* **spec:** `travel_rule.retrieve_settings()` (`GET /v3/travel-rule/settings/`): response `networks.verifyvasp.connected`: can now be null ([e9779a0](https://github.com/didit-protocol/sdk-php/commit/e9779a0db0cbfcb198f3fd02d239811535c30189))
* **spec:** `travel_rule.retrieve_settings()` (`GET /v3/travel-rule/settings/`): response `networks.verifyvasp.platform_available`: can now be null ([e9779a0](https://github.com/didit-protocol/sdk-php/commit/e9779a0db0cbfcb198f3fd02d239811535c30189))
* **spec:** `travel_rule.retrieve_settings()` (`GET /v3/travel-rule/settings/`): response `networks.verifyvasp.reason`: can now be null ([e9779a0](https://github.com/didit-protocol/sdk-php/commit/e9779a0db0cbfcb198f3fd02d239811535c30189))
* **spec:** `travel_rule.retrieve_settings()` (`GET /v3/travel-rule/settings/`): response `networks.verifyvasp.routed_30d`: can now be null ([e9779a0](https://github.com/didit-protocol/sdk-php/commit/e9779a0db0cbfcb198f3fd02d239811535c30189))
* **spec:** `travel_rule.retrieve_settings()` (`GET /v3/travel-rule/settings/`): response `networks.verifyvasp.state`: can now be null ([e9779a0](https://github.com/didit-protocol/sdk-php/commit/e9779a0db0cbfcb198f3fd02d239811535c30189))
* **spec:** `travel_rule.retrieve_settings()` (`GET /v3/travel-rule/settings/`): response `networks.verifyvasp.vasps_reachable`: can now be null ([e9779a0](https://github.com/didit-protocol/sdk-php/commit/e9779a0db0cbfcb198f3fd02d239811535c30189))
* **spec:** `travel_rule.update_settings()` (`PUT /v3/travel-rule/settings/`): response `networks.gtr.connected`: can now be null ([e9779a0](https://github.com/didit-protocol/sdk-php/commit/e9779a0db0cbfcb198f3fd02d239811535c30189))
* **spec:** `travel_rule.update_settings()` (`PUT /v3/travel-rule/settings/`): response `networks.gtr.platform_available`: can now be null ([e9779a0](https://github.com/didit-protocol/sdk-php/commit/e9779a0db0cbfcb198f3fd02d239811535c30189))
* **spec:** `travel_rule.update_settings()` (`PUT /v3/travel-rule/settings/`): response `networks.gtr.reason`: can now be null ([e9779a0](https://github.com/didit-protocol/sdk-php/commit/e9779a0db0cbfcb198f3fd02d239811535c30189))
* **spec:** `travel_rule.update_settings()` (`PUT /v3/travel-rule/settings/`): response `networks.gtr.routed_30d`: can now be null ([e9779a0](https://github.com/didit-protocol/sdk-php/commit/e9779a0db0cbfcb198f3fd02d239811535c30189))
* **spec:** `travel_rule.update_settings()` (`PUT /v3/travel-rule/settings/`): response `networks.gtr.state`: can now be null ([e9779a0](https://github.com/didit-protocol/sdk-php/commit/e9779a0db0cbfcb198f3fd02d239811535c30189))
* **spec:** `travel_rule.update_settings()` (`PUT /v3/travel-rule/settings/`): response `networks.gtr.vasps_reachable`: can now be null ([e9779a0](https://github.com/didit-protocol/sdk-php/commit/e9779a0db0cbfcb198f3fd02d239811535c30189))
* **spec:** `travel_rule.update_settings()` (`PUT /v3/travel-rule/settings/`): response `networks.sygna.connected`: can now be null ([e9779a0](https://github.com/didit-protocol/sdk-php/commit/e9779a0db0cbfcb198f3fd02d239811535c30189))
* **spec:** `travel_rule.update_settings()` (`PUT /v3/travel-rule/settings/`): response `networks.sygna.platform_available`: can now be null ([e9779a0](https://github.com/didit-protocol/sdk-php/commit/e9779a0db0cbfcb198f3fd02d239811535c30189))
* **spec:** `travel_rule.update_settings()` (`PUT /v3/travel-rule/settings/`): response `networks.sygna.reason`: can now be null ([e9779a0](https://github.com/didit-protocol/sdk-php/commit/e9779a0db0cbfcb198f3fd02d239811535c30189))
* **spec:** `travel_rule.update_settings()` (`PUT /v3/travel-rule/settings/`): response `networks.sygna.routed_30d`: can now be null ([e9779a0](https://github.com/didit-protocol/sdk-php/commit/e9779a0db0cbfcb198f3fd02d239811535c30189))
* **spec:** `travel_rule.update_settings()` (`PUT /v3/travel-rule/settings/`): response `networks.sygna.state`: can now be null ([e9779a0](https://github.com/didit-protocol/sdk-php/commit/e9779a0db0cbfcb198f3fd02d239811535c30189))
* **spec:** `travel_rule.update_settings()` (`PUT /v3/travel-rule/settings/`): response `networks.sygna.vasps_reachable`: can now be null ([e9779a0](https://github.com/didit-protocol/sdk-php/commit/e9779a0db0cbfcb198f3fd02d239811535c30189))
* **spec:** `travel_rule.update_settings()` (`PUT /v3/travel-rule/settings/`): response `networks.trust.connected`: can now be null ([e9779a0](https://github.com/didit-protocol/sdk-php/commit/e9779a0db0cbfcb198f3fd02d239811535c30189))
* **spec:** `travel_rule.update_settings()` (`PUT /v3/travel-rule/settings/`): response `networks.trust.platform_available`: can now be null ([e9779a0](https://github.com/didit-protocol/sdk-php/commit/e9779a0db0cbfcb198f3fd02d239811535c30189))
* **spec:** `travel_rule.update_settings()` (`PUT /v3/travel-rule/settings/`): response `networks.trust.reason`: can now be null ([e9779a0](https://github.com/didit-protocol/sdk-php/commit/e9779a0db0cbfcb198f3fd02d239811535c30189))
* **spec:** `travel_rule.update_settings()` (`PUT /v3/travel-rule/settings/`): response `networks.trust.routed_30d`: can now be null ([e9779a0](https://github.com/didit-protocol/sdk-php/commit/e9779a0db0cbfcb198f3fd02d239811535c30189))
* **spec:** `travel_rule.update_settings()` (`PUT /v3/travel-rule/settings/`): response `networks.trust.state`: can now be null ([e9779a0](https://github.com/didit-protocol/sdk-php/commit/e9779a0db0cbfcb198f3fd02d239811535c30189))
* **spec:** `travel_rule.update_settings()` (`PUT /v3/travel-rule/settings/`): response `networks.trust.vasps_reachable`: can now be null ([e9779a0](https://github.com/didit-protocol/sdk-php/commit/e9779a0db0cbfcb198f3fd02d239811535c30189))
* **spec:** `travel_rule.update_settings()` (`PUT /v3/travel-rule/settings/`): response `networks.verifyvasp.connected`: can now be null ([e9779a0](https://github.com/didit-protocol/sdk-php/commit/e9779a0db0cbfcb198f3fd02d239811535c30189))
* **spec:** `travel_rule.update_settings()` (`PUT /v3/travel-rule/settings/`): response `networks.verifyvasp.platform_available`: can now be null ([e9779a0](https://github.com/didit-protocol/sdk-php/commit/e9779a0db0cbfcb198f3fd02d239811535c30189))
* **spec:** `travel_rule.update_settings()` (`PUT /v3/travel-rule/settings/`): response `networks.verifyvasp.reason`: can now be null ([e9779a0](https://github.com/didit-protocol/sdk-php/commit/e9779a0db0cbfcb198f3fd02d239811535c30189))
* **spec:** `travel_rule.update_settings()` (`PUT /v3/travel-rule/settings/`): response `networks.verifyvasp.routed_30d`: can now be null ([e9779a0](https://github.com/didit-protocol/sdk-php/commit/e9779a0db0cbfcb198f3fd02d239811535c30189))
* **spec:** `travel_rule.update_settings()` (`PUT /v3/travel-rule/settings/`): response `networks.verifyvasp.state`: can now be null ([e9779a0](https://github.com/didit-protocol/sdk-php/commit/e9779a0db0cbfcb198f3fd02d239811535c30189))
* **spec:** `travel_rule.update_settings()` (`PUT /v3/travel-rule/settings/`): response `networks.verifyvasp.vasps_reachable`: can now be null ([e9779a0](https://github.com/didit-protocol/sdk-php/commit/e9779a0db0cbfcb198f3fd02d239811535c30189))
* **spec:** `travel_rule.workspace.claim()` (`POST /v3/travel-rule/workspace/claim/`): response `settings.networks.gtr.connected`: can now be null ([e9779a0](https://github.com/didit-protocol/sdk-php/commit/e9779a0db0cbfcb198f3fd02d239811535c30189))
* **spec:** `travel_rule.workspace.claim()` (`POST /v3/travel-rule/workspace/claim/`): response `settings.networks.gtr.platform_available`: can now be null ([e9779a0](https://github.com/didit-protocol/sdk-php/commit/e9779a0db0cbfcb198f3fd02d239811535c30189))
* **spec:** `travel_rule.workspace.claim()` (`POST /v3/travel-rule/workspace/claim/`): response `settings.networks.gtr.reason`: can now be null ([e9779a0](https://github.com/didit-protocol/sdk-php/commit/e9779a0db0cbfcb198f3fd02d239811535c30189))
* **spec:** `travel_rule.workspace.claim()` (`POST /v3/travel-rule/workspace/claim/`): response `settings.networks.gtr.routed_30d`: can now be null ([e9779a0](https://github.com/didit-protocol/sdk-php/commit/e9779a0db0cbfcb198f3fd02d239811535c30189))
* **spec:** `travel_rule.workspace.claim()` (`POST /v3/travel-rule/workspace/claim/`): response `settings.networks.gtr.state`: can now be null ([e9779a0](https://github.com/didit-protocol/sdk-php/commit/e9779a0db0cbfcb198f3fd02d239811535c30189))
* **spec:** `travel_rule.workspace.claim()` (`POST /v3/travel-rule/workspace/claim/`): response `settings.networks.gtr.vasps_reachable`: can now be null ([e9779a0](https://github.com/didit-protocol/sdk-php/commit/e9779a0db0cbfcb198f3fd02d239811535c30189))
* **spec:** `travel_rule.workspace.claim()` (`POST /v3/travel-rule/workspace/claim/`): response `settings.networks.sygna.connected`: can now be null ([e9779a0](https://github.com/didit-protocol/sdk-php/commit/e9779a0db0cbfcb198f3fd02d239811535c30189))
* **spec:** `travel_rule.workspace.claim()` (`POST /v3/travel-rule/workspace/claim/`): response `settings.networks.sygna.platform_available`: can now be null ([e9779a0](https://github.com/didit-protocol/sdk-php/commit/e9779a0db0cbfcb198f3fd02d239811535c30189))
* **spec:** `travel_rule.workspace.claim()` (`POST /v3/travel-rule/workspace/claim/`): response `settings.networks.sygna.reason`: can now be null ([e9779a0](https://github.com/didit-protocol/sdk-php/commit/e9779a0db0cbfcb198f3fd02d239811535c30189))
* **spec:** `travel_rule.workspace.claim()` (`POST /v3/travel-rule/workspace/claim/`): response `settings.networks.sygna.routed_30d`: can now be null ([e9779a0](https://github.com/didit-protocol/sdk-php/commit/e9779a0db0cbfcb198f3fd02d239811535c30189))
* **spec:** `travel_rule.workspace.claim()` (`POST /v3/travel-rule/workspace/claim/`): response `settings.networks.sygna.state`: can now be null ([e9779a0](https://github.com/didit-protocol/sdk-php/commit/e9779a0db0cbfcb198f3fd02d239811535c30189))
* **spec:** `travel_rule.workspace.claim()` (`POST /v3/travel-rule/workspace/claim/`): response `settings.networks.sygna.vasps_reachable`: can now be null ([e9779a0](https://github.com/didit-protocol/sdk-php/commit/e9779a0db0cbfcb198f3fd02d239811535c30189))
* **spec:** `travel_rule.workspace.claim()` (`POST /v3/travel-rule/workspace/claim/`): response `settings.networks.trust.connected`: can now be null ([e9779a0](https://github.com/didit-protocol/sdk-php/commit/e9779a0db0cbfcb198f3fd02d239811535c30189))
* **spec:** `travel_rule.workspace.claim()` (`POST /v3/travel-rule/workspace/claim/`): response `settings.networks.trust.platform_available`: can now be null ([e9779a0](https://github.com/didit-protocol/sdk-php/commit/e9779a0db0cbfcb198f3fd02d239811535c30189))
* **spec:** `travel_rule.workspace.claim()` (`POST /v3/travel-rule/workspace/claim/`): response `settings.networks.trust.reason`: can now be null ([e9779a0](https://github.com/didit-protocol/sdk-php/commit/e9779a0db0cbfcb198f3fd02d239811535c30189))
* **spec:** `travel_rule.workspace.claim()` (`POST /v3/travel-rule/workspace/claim/`): response `settings.networks.trust.routed_30d`: can now be null ([e9779a0](https://github.com/didit-protocol/sdk-php/commit/e9779a0db0cbfcb198f3fd02d239811535c30189))
* **spec:** `travel_rule.workspace.claim()` (`POST /v3/travel-rule/workspace/claim/`): response `settings.networks.trust.state`: can now be null ([e9779a0](https://github.com/didit-protocol/sdk-php/commit/e9779a0db0cbfcb198f3fd02d239811535c30189))
* **spec:** `travel_rule.workspace.claim()` (`POST /v3/travel-rule/workspace/claim/`): response `settings.networks.trust.vasps_reachable`: can now be null ([e9779a0](https://github.com/didit-protocol/sdk-php/commit/e9779a0db0cbfcb198f3fd02d239811535c30189))
* **spec:** `travel_rule.workspace.claim()` (`POST /v3/travel-rule/workspace/claim/`): response `settings.networks.verifyvasp.connected`: can now be null ([e9779a0](https://github.com/didit-protocol/sdk-php/commit/e9779a0db0cbfcb198f3fd02d239811535c30189))
* **spec:** `travel_rule.workspace.claim()` (`POST /v3/travel-rule/workspace/claim/`): response `settings.networks.verifyvasp.platform_available`: can now be null ([e9779a0](https://github.com/didit-protocol/sdk-php/commit/e9779a0db0cbfcb198f3fd02d239811535c30189))
* **spec:** `travel_rule.workspace.claim()` (`POST /v3/travel-rule/workspace/claim/`): response `settings.networks.verifyvasp.reason`: can now be null ([e9779a0](https://github.com/didit-protocol/sdk-php/commit/e9779a0db0cbfcb198f3fd02d239811535c30189))
* **spec:** `travel_rule.workspace.claim()` (`POST /v3/travel-rule/workspace/claim/`): response `settings.networks.verifyvasp.routed_30d`: can now be null ([e9779a0](https://github.com/didit-protocol/sdk-php/commit/e9779a0db0cbfcb198f3fd02d239811535c30189))
* **spec:** `travel_rule.workspace.claim()` (`POST /v3/travel-rule/workspace/claim/`): response `settings.networks.verifyvasp.state`: can now be null ([e9779a0](https://github.com/didit-protocol/sdk-php/commit/e9779a0db0cbfcb198f3fd02d239811535c30189))
* **spec:** `travel_rule.workspace.claim()` (`POST /v3/travel-rule/workspace/claim/`): response `settings.networks.verifyvasp.vasps_reachable`: can now be null ([e9779a0](https://github.com/didit-protocol/sdk-php/commit/e9779a0db0cbfcb198f3fd02d239811535c30189))
* **spec:** `travel_rule.workspace.confirm_domain()` (`POST /v3/travel-rule/workspace/domain/confirm/`): response `settings.networks.gtr.connected`: can now be null ([e9779a0](https://github.com/didit-protocol/sdk-php/commit/e9779a0db0cbfcb198f3fd02d239811535c30189))
* **spec:** `travel_rule.workspace.confirm_domain()` (`POST /v3/travel-rule/workspace/domain/confirm/`): response `settings.networks.gtr.platform_available`: can now be null ([e9779a0](https://github.com/didit-protocol/sdk-php/commit/e9779a0db0cbfcb198f3fd02d239811535c30189))
* **spec:** `travel_rule.workspace.confirm_domain()` (`POST /v3/travel-rule/workspace/domain/confirm/`): response `settings.networks.gtr.reason`: can now be null ([e9779a0](https://github.com/didit-protocol/sdk-php/commit/e9779a0db0cbfcb198f3fd02d239811535c30189))
* **spec:** `travel_rule.workspace.confirm_domain()` (`POST /v3/travel-rule/workspace/domain/confirm/`): response `settings.networks.gtr.routed_30d`: can now be null ([e9779a0](https://github.com/didit-protocol/sdk-php/commit/e9779a0db0cbfcb198f3fd02d239811535c30189))
* **spec:** `travel_rule.workspace.confirm_domain()` (`POST /v3/travel-rule/workspace/domain/confirm/`): response `settings.networks.gtr.state`: can now be null ([e9779a0](https://github.com/didit-protocol/sdk-php/commit/e9779a0db0cbfcb198f3fd02d239811535c30189))
* **spec:** `travel_rule.workspace.confirm_domain()` (`POST /v3/travel-rule/workspace/domain/confirm/`): response `settings.networks.gtr.vasps_reachable`: can now be null ([e9779a0](https://github.com/didit-protocol/sdk-php/commit/e9779a0db0cbfcb198f3fd02d239811535c30189))
* **spec:** `travel_rule.workspace.confirm_domain()` (`POST /v3/travel-rule/workspace/domain/confirm/`): response `settings.networks.sygna.connected`: can now be null ([e9779a0](https://github.com/didit-protocol/sdk-php/commit/e9779a0db0cbfcb198f3fd02d239811535c30189))
* **spec:** `travel_rule.workspace.confirm_domain()` (`POST /v3/travel-rule/workspace/domain/confirm/`): response `settings.networks.sygna.platform_available`: can now be null ([e9779a0](https://github.com/didit-protocol/sdk-php/commit/e9779a0db0cbfcb198f3fd02d239811535c30189))
* **spec:** `travel_rule.workspace.confirm_domain()` (`POST /v3/travel-rule/workspace/domain/confirm/`): response `settings.networks.sygna.reason`: can now be null ([e9779a0](https://github.com/didit-protocol/sdk-php/commit/e9779a0db0cbfcb198f3fd02d239811535c30189))
* **spec:** `travel_rule.workspace.confirm_domain()` (`POST /v3/travel-rule/workspace/domain/confirm/`): response `settings.networks.sygna.routed_30d`: can now be null ([e9779a0](https://github.com/didit-protocol/sdk-php/commit/e9779a0db0cbfcb198f3fd02d239811535c30189))
* **spec:** `travel_rule.workspace.confirm_domain()` (`POST /v3/travel-rule/workspace/domain/confirm/`): response `settings.networks.sygna.state`: can now be null ([e9779a0](https://github.com/didit-protocol/sdk-php/commit/e9779a0db0cbfcb198f3fd02d239811535c30189))
* **spec:** `travel_rule.workspace.confirm_domain()` (`POST /v3/travel-rule/workspace/domain/confirm/`): response `settings.networks.sygna.vasps_reachable`: can now be null ([e9779a0](https://github.com/didit-protocol/sdk-php/commit/e9779a0db0cbfcb198f3fd02d239811535c30189))
* **spec:** `travel_rule.workspace.confirm_domain()` (`POST /v3/travel-rule/workspace/domain/confirm/`): response `settings.networks.trust.connected`: can now be null ([e9779a0](https://github.com/didit-protocol/sdk-php/commit/e9779a0db0cbfcb198f3fd02d239811535c30189))
* **spec:** `travel_rule.workspace.confirm_domain()` (`POST /v3/travel-rule/workspace/domain/confirm/`): response `settings.networks.trust.platform_available`: can now be null ([e9779a0](https://github.com/didit-protocol/sdk-php/commit/e9779a0db0cbfcb198f3fd02d239811535c30189))
* **spec:** `travel_rule.workspace.confirm_domain()` (`POST /v3/travel-rule/workspace/domain/confirm/`): response `settings.networks.trust.reason`: can now be null ([e9779a0](https://github.com/didit-protocol/sdk-php/commit/e9779a0db0cbfcb198f3fd02d239811535c30189))
* **spec:** `travel_rule.workspace.confirm_domain()` (`POST /v3/travel-rule/workspace/domain/confirm/`): response `settings.networks.trust.routed_30d`: can now be null ([e9779a0](https://github.com/didit-protocol/sdk-php/commit/e9779a0db0cbfcb198f3fd02d239811535c30189))
* **spec:** `travel_rule.workspace.confirm_domain()` (`POST /v3/travel-rule/workspace/domain/confirm/`): response `settings.networks.trust.state`: can now be null ([e9779a0](https://github.com/didit-protocol/sdk-php/commit/e9779a0db0cbfcb198f3fd02d239811535c30189))
* **spec:** `travel_rule.workspace.confirm_domain()` (`POST /v3/travel-rule/workspace/domain/confirm/`): response `settings.networks.trust.vasps_reachable`: can now be null ([e9779a0](https://github.com/didit-protocol/sdk-php/commit/e9779a0db0cbfcb198f3fd02d239811535c30189))
* **spec:** `travel_rule.workspace.confirm_domain()` (`POST /v3/travel-rule/workspace/domain/confirm/`): response `settings.networks.verifyvasp.connected`: can now be null ([e9779a0](https://github.com/didit-protocol/sdk-php/commit/e9779a0db0cbfcb198f3fd02d239811535c30189))
* **spec:** `travel_rule.workspace.confirm_domain()` (`POST /v3/travel-rule/workspace/domain/confirm/`): response `settings.networks.verifyvasp.platform_available`: can now be null ([e9779a0](https://github.com/didit-protocol/sdk-php/commit/e9779a0db0cbfcb198f3fd02d239811535c30189))
* **spec:** `travel_rule.workspace.confirm_domain()` (`POST /v3/travel-rule/workspace/domain/confirm/`): response `settings.networks.verifyvasp.reason`: can now be null ([e9779a0](https://github.com/didit-protocol/sdk-php/commit/e9779a0db0cbfcb198f3fd02d239811535c30189))
* **spec:** `travel_rule.workspace.confirm_domain()` (`POST /v3/travel-rule/workspace/domain/confirm/`): response `settings.networks.verifyvasp.routed_30d`: can now be null ([e9779a0](https://github.com/didit-protocol/sdk-php/commit/e9779a0db0cbfcb198f3fd02d239811535c30189))
* **spec:** `travel_rule.workspace.confirm_domain()` (`POST /v3/travel-rule/workspace/domain/confirm/`): response `settings.networks.verifyvasp.state`: can now be null ([e9779a0](https://github.com/didit-protocol/sdk-php/commit/e9779a0db0cbfcb198f3fd02d239811535c30189))
* **spec:** `travel_rule.workspace.confirm_domain()` (`POST /v3/travel-rule/workspace/domain/confirm/`): response `settings.networks.verifyvasp.vasps_reachable`: can now be null ([e9779a0](https://github.com/didit-protocol/sdk-php/commit/e9779a0db0cbfcb198f3fd02d239811535c30189))
* **spec:** `travel_rule.workspace.enable_billing()` (`POST /v3/travel-rule/workspace/billing/`): response `settings.networks.gtr.connected`: can now be null ([e9779a0](https://github.com/didit-protocol/sdk-php/commit/e9779a0db0cbfcb198f3fd02d239811535c30189))
* **spec:** `travel_rule.workspace.enable_billing()` (`POST /v3/travel-rule/workspace/billing/`): response `settings.networks.gtr.platform_available`: can now be null ([e9779a0](https://github.com/didit-protocol/sdk-php/commit/e9779a0db0cbfcb198f3fd02d239811535c30189))
* **spec:** `travel_rule.workspace.enable_billing()` (`POST /v3/travel-rule/workspace/billing/`): response `settings.networks.gtr.reason`: can now be null ([e9779a0](https://github.com/didit-protocol/sdk-php/commit/e9779a0db0cbfcb198f3fd02d239811535c30189))
* **spec:** `travel_rule.workspace.enable_billing()` (`POST /v3/travel-rule/workspace/billing/`): response `settings.networks.gtr.routed_30d`: can now be null ([e9779a0](https://github.com/didit-protocol/sdk-php/commit/e9779a0db0cbfcb198f3fd02d239811535c30189))
* **spec:** `travel_rule.workspace.enable_billing()` (`POST /v3/travel-rule/workspace/billing/`): response `settings.networks.gtr.state`: can now be null ([e9779a0](https://github.com/didit-protocol/sdk-php/commit/e9779a0db0cbfcb198f3fd02d239811535c30189))
* **spec:** `travel_rule.workspace.enable_billing()` (`POST /v3/travel-rule/workspace/billing/`): response `settings.networks.gtr.vasps_reachable`: can now be null ([e9779a0](https://github.com/didit-protocol/sdk-php/commit/e9779a0db0cbfcb198f3fd02d239811535c30189))
* **spec:** `travel_rule.workspace.enable_billing()` (`POST /v3/travel-rule/workspace/billing/`): response `settings.networks.sygna.connected`: can now be null ([e9779a0](https://github.com/didit-protocol/sdk-php/commit/e9779a0db0cbfcb198f3fd02d239811535c30189))
* **spec:** `travel_rule.workspace.enable_billing()` (`POST /v3/travel-rule/workspace/billing/`): response `settings.networks.sygna.platform_available`: can now be null ([e9779a0](https://github.com/didit-protocol/sdk-php/commit/e9779a0db0cbfcb198f3fd02d239811535c30189))
* **spec:** `travel_rule.workspace.enable_billing()` (`POST /v3/travel-rule/workspace/billing/`): response `settings.networks.sygna.reason`: can now be null ([e9779a0](https://github.com/didit-protocol/sdk-php/commit/e9779a0db0cbfcb198f3fd02d239811535c30189))
* **spec:** `travel_rule.workspace.enable_billing()` (`POST /v3/travel-rule/workspace/billing/`): response `settings.networks.sygna.routed_30d`: can now be null ([e9779a0](https://github.com/didit-protocol/sdk-php/commit/e9779a0db0cbfcb198f3fd02d239811535c30189))
* **spec:** `travel_rule.workspace.enable_billing()` (`POST /v3/travel-rule/workspace/billing/`): response `settings.networks.sygna.state`: can now be null ([e9779a0](https://github.com/didit-protocol/sdk-php/commit/e9779a0db0cbfcb198f3fd02d239811535c30189))
* **spec:** `travel_rule.workspace.enable_billing()` (`POST /v3/travel-rule/workspace/billing/`): response `settings.networks.sygna.vasps_reachable`: can now be null ([e9779a0](https://github.com/didit-protocol/sdk-php/commit/e9779a0db0cbfcb198f3fd02d239811535c30189))
* **spec:** `travel_rule.workspace.enable_billing()` (`POST /v3/travel-rule/workspace/billing/`): response `settings.networks.trust.connected`: can now be null ([e9779a0](https://github.com/didit-protocol/sdk-php/commit/e9779a0db0cbfcb198f3fd02d239811535c30189))
* **spec:** `travel_rule.workspace.enable_billing()` (`POST /v3/travel-rule/workspace/billing/`): response `settings.networks.trust.platform_available`: can now be null ([e9779a0](https://github.com/didit-protocol/sdk-php/commit/e9779a0db0cbfcb198f3fd02d239811535c30189))
* **spec:** `travel_rule.workspace.enable_billing()` (`POST /v3/travel-rule/workspace/billing/`): response `settings.networks.trust.reason`: can now be null ([e9779a0](https://github.com/didit-protocol/sdk-php/commit/e9779a0db0cbfcb198f3fd02d239811535c30189))
* **spec:** `travel_rule.workspace.enable_billing()` (`POST /v3/travel-rule/workspace/billing/`): response `settings.networks.trust.routed_30d`: can now be null ([e9779a0](https://github.com/didit-protocol/sdk-php/commit/e9779a0db0cbfcb198f3fd02d239811535c30189))
* **spec:** `travel_rule.workspace.enable_billing()` (`POST /v3/travel-rule/workspace/billing/`): response `settings.networks.trust.state`: can now be null ([e9779a0](https://github.com/didit-protocol/sdk-php/commit/e9779a0db0cbfcb198f3fd02d239811535c30189))
* **spec:** `travel_rule.workspace.enable_billing()` (`POST /v3/travel-rule/workspace/billing/`): response `settings.networks.trust.vasps_reachable`: can now be null ([e9779a0](https://github.com/didit-protocol/sdk-php/commit/e9779a0db0cbfcb198f3fd02d239811535c30189))
* **spec:** `travel_rule.workspace.enable_billing()` (`POST /v3/travel-rule/workspace/billing/`): response `settings.networks.verifyvasp.connected`: can now be null ([e9779a0](https://github.com/didit-protocol/sdk-php/commit/e9779a0db0cbfcb198f3fd02d239811535c30189))
* **spec:** `travel_rule.workspace.enable_billing()` (`POST /v3/travel-rule/workspace/billing/`): response `settings.networks.verifyvasp.platform_available`: can now be null ([e9779a0](https://github.com/didit-protocol/sdk-php/commit/e9779a0db0cbfcb198f3fd02d239811535c30189))
* **spec:** `travel_rule.workspace.enable_billing()` (`POST /v3/travel-rule/workspace/billing/`): response `settings.networks.verifyvasp.reason`: can now be null ([e9779a0](https://github.com/didit-protocol/sdk-php/commit/e9779a0db0cbfcb198f3fd02d239811535c30189))
* **spec:** `travel_rule.workspace.enable_billing()` (`POST /v3/travel-rule/workspace/billing/`): response `settings.networks.verifyvasp.routed_30d`: can now be null ([e9779a0](https://github.com/didit-protocol/sdk-php/commit/e9779a0db0cbfcb198f3fd02d239811535c30189))
* **spec:** `travel_rule.workspace.enable_billing()` (`POST /v3/travel-rule/workspace/billing/`): response `settings.networks.verifyvasp.state`: can now be null ([e9779a0](https://github.com/didit-protocol/sdk-php/commit/e9779a0db0cbfcb198f3fd02d239811535c30189))
* **spec:** `travel_rule.workspace.enable_billing()` (`POST /v3/travel-rule/workspace/billing/`): response `settings.networks.verifyvasp.vasps_reachable`: can now be null ([e9779a0](https://github.com/didit-protocol/sdk-php/commit/e9779a0db0cbfcb198f3fd02d239811535c30189))
* **spec:** `travel_rule.workspace.get()` (`GET /v3/travel-rule/workspace/`): response `settings.networks.gtr.connected`: can now be null ([e9779a0](https://github.com/didit-protocol/sdk-php/commit/e9779a0db0cbfcb198f3fd02d239811535c30189))
* **spec:** `travel_rule.workspace.get()` (`GET /v3/travel-rule/workspace/`): response `settings.networks.gtr.platform_available`: can now be null ([e9779a0](https://github.com/didit-protocol/sdk-php/commit/e9779a0db0cbfcb198f3fd02d239811535c30189))
* **spec:** `travel_rule.workspace.get()` (`GET /v3/travel-rule/workspace/`): response `settings.networks.gtr.reason`: can now be null ([e9779a0](https://github.com/didit-protocol/sdk-php/commit/e9779a0db0cbfcb198f3fd02d239811535c30189))
* **spec:** `travel_rule.workspace.get()` (`GET /v3/travel-rule/workspace/`): response `settings.networks.gtr.routed_30d`: can now be null ([e9779a0](https://github.com/didit-protocol/sdk-php/commit/e9779a0db0cbfcb198f3fd02d239811535c30189))
* **spec:** `travel_rule.workspace.get()` (`GET /v3/travel-rule/workspace/`): response `settings.networks.gtr.state`: can now be null ([e9779a0](https://github.com/didit-protocol/sdk-php/commit/e9779a0db0cbfcb198f3fd02d239811535c30189))
* **spec:** `travel_rule.workspace.get()` (`GET /v3/travel-rule/workspace/`): response `settings.networks.gtr.vasps_reachable`: can now be null ([e9779a0](https://github.com/didit-protocol/sdk-php/commit/e9779a0db0cbfcb198f3fd02d239811535c30189))
* **spec:** `travel_rule.workspace.get()` (`GET /v3/travel-rule/workspace/`): response `settings.networks.sygna.connected`: can now be null ([e9779a0](https://github.com/didit-protocol/sdk-php/commit/e9779a0db0cbfcb198f3fd02d239811535c30189))
* **spec:** `travel_rule.workspace.get()` (`GET /v3/travel-rule/workspace/`): response `settings.networks.sygna.platform_available`: can now be null ([e9779a0](https://github.com/didit-protocol/sdk-php/commit/e9779a0db0cbfcb198f3fd02d239811535c30189))
* **spec:** `travel_rule.workspace.get()` (`GET /v3/travel-rule/workspace/`): response `settings.networks.sygna.reason`: can now be null ([e9779a0](https://github.com/didit-protocol/sdk-php/commit/e9779a0db0cbfcb198f3fd02d239811535c30189))
* **spec:** `travel_rule.workspace.get()` (`GET /v3/travel-rule/workspace/`): response `settings.networks.sygna.routed_30d`: can now be null ([e9779a0](https://github.com/didit-protocol/sdk-php/commit/e9779a0db0cbfcb198f3fd02d239811535c30189))
* **spec:** `travel_rule.workspace.get()` (`GET /v3/travel-rule/workspace/`): response `settings.networks.sygna.state`: can now be null ([e9779a0](https://github.com/didit-protocol/sdk-php/commit/e9779a0db0cbfcb198f3fd02d239811535c30189))
* **spec:** `travel_rule.workspace.get()` (`GET /v3/travel-rule/workspace/`): response `settings.networks.sygna.vasps_reachable`: can now be null ([e9779a0](https://github.com/didit-protocol/sdk-php/commit/e9779a0db0cbfcb198f3fd02d239811535c30189))
* **spec:** `travel_rule.workspace.get()` (`GET /v3/travel-rule/workspace/`): response `settings.networks.trust.connected`: can now be null ([e9779a0](https://github.com/didit-protocol/sdk-php/commit/e9779a0db0cbfcb198f3fd02d239811535c30189))
* **spec:** `travel_rule.workspace.get()` (`GET /v3/travel-rule/workspace/`): response `settings.networks.trust.platform_available`: can now be null ([e9779a0](https://github.com/didit-protocol/sdk-php/commit/e9779a0db0cbfcb198f3fd02d239811535c30189))
* **spec:** `travel_rule.workspace.get()` (`GET /v3/travel-rule/workspace/`): response `settings.networks.trust.reason`: can now be null ([e9779a0](https://github.com/didit-protocol/sdk-php/commit/e9779a0db0cbfcb198f3fd02d239811535c30189))
* **spec:** `travel_rule.workspace.get()` (`GET /v3/travel-rule/workspace/`): response `settings.networks.trust.routed_30d`: can now be null ([e9779a0](https://github.com/didit-protocol/sdk-php/commit/e9779a0db0cbfcb198f3fd02d239811535c30189))
* **spec:** `travel_rule.workspace.get()` (`GET /v3/travel-rule/workspace/`): response `settings.networks.trust.state`: can now be null ([e9779a0](https://github.com/didit-protocol/sdk-php/commit/e9779a0db0cbfcb198f3fd02d239811535c30189))
* **spec:** `travel_rule.workspace.get()` (`GET /v3/travel-rule/workspace/`): response `settings.networks.trust.vasps_reachable`: can now be null ([e9779a0](https://github.com/didit-protocol/sdk-php/commit/e9779a0db0cbfcb198f3fd02d239811535c30189))
* **spec:** `travel_rule.workspace.get()` (`GET /v3/travel-rule/workspace/`): response `settings.networks.verifyvasp.connected`: can now be null ([e9779a0](https://github.com/didit-protocol/sdk-php/commit/e9779a0db0cbfcb198f3fd02d239811535c30189))
* **spec:** `travel_rule.workspace.get()` (`GET /v3/travel-rule/workspace/`): response `settings.networks.verifyvasp.platform_available`: can now be null ([e9779a0](https://github.com/didit-protocol/sdk-php/commit/e9779a0db0cbfcb198f3fd02d239811535c30189))
* **spec:** `travel_rule.workspace.get()` (`GET /v3/travel-rule/workspace/`): response `settings.networks.verifyvasp.reason`: can now be null ([e9779a0](https://github.com/didit-protocol/sdk-php/commit/e9779a0db0cbfcb198f3fd02d239811535c30189))
* **spec:** `travel_rule.workspace.get()` (`GET /v3/travel-rule/workspace/`): response `settings.networks.verifyvasp.routed_30d`: can now be null ([e9779a0](https://github.com/didit-protocol/sdk-php/commit/e9779a0db0cbfcb198f3fd02d239811535c30189))
* **spec:** `travel_rule.workspace.get()` (`GET /v3/travel-rule/workspace/`): response `settings.networks.verifyvasp.state`: can now be null ([e9779a0](https://github.com/didit-protocol/sdk-php/commit/e9779a0db0cbfcb198f3fd02d239811535c30189))
* **spec:** `travel_rule.workspace.get()` (`GET /v3/travel-rule/workspace/`): response `settings.networks.verifyvasp.vasps_reachable`: can now be null ([e9779a0](https://github.com/didit-protocol/sdk-php/commit/e9779a0db0cbfcb198f3fd02d239811535c30189))
* **spec:** `travel_rule.workspace.verify_domain_dns()` (`POST /v3/travel-rule/workspace/domain/dns/`): response `settings.networks.gtr.connected`: can now be null ([e9779a0](https://github.com/didit-protocol/sdk-php/commit/e9779a0db0cbfcb198f3fd02d239811535c30189))
* **spec:** `travel_rule.workspace.verify_domain_dns()` (`POST /v3/travel-rule/workspace/domain/dns/`): response `settings.networks.gtr.platform_available`: can now be null ([e9779a0](https://github.com/didit-protocol/sdk-php/commit/e9779a0db0cbfcb198f3fd02d239811535c30189))
* **spec:** `travel_rule.workspace.verify_domain_dns()` (`POST /v3/travel-rule/workspace/domain/dns/`): response `settings.networks.gtr.reason`: can now be null ([e9779a0](https://github.com/didit-protocol/sdk-php/commit/e9779a0db0cbfcb198f3fd02d239811535c30189))
* **spec:** `travel_rule.workspace.verify_domain_dns()` (`POST /v3/travel-rule/workspace/domain/dns/`): response `settings.networks.gtr.routed_30d`: can now be null ([e9779a0](https://github.com/didit-protocol/sdk-php/commit/e9779a0db0cbfcb198f3fd02d239811535c30189))
* **spec:** `travel_rule.workspace.verify_domain_dns()` (`POST /v3/travel-rule/workspace/domain/dns/`): response `settings.networks.gtr.state`: can now be null ([e9779a0](https://github.com/didit-protocol/sdk-php/commit/e9779a0db0cbfcb198f3fd02d239811535c30189))
* **spec:** `travel_rule.workspace.verify_domain_dns()` (`POST /v3/travel-rule/workspace/domain/dns/`): response `settings.networks.gtr.vasps_reachable`: can now be null ([e9779a0](https://github.com/didit-protocol/sdk-php/commit/e9779a0db0cbfcb198f3fd02d239811535c30189))
* **spec:** `travel_rule.workspace.verify_domain_dns()` (`POST /v3/travel-rule/workspace/domain/dns/`): response `settings.networks.sygna.connected`: can now be null ([e9779a0](https://github.com/didit-protocol/sdk-php/commit/e9779a0db0cbfcb198f3fd02d239811535c30189))
* **spec:** `travel_rule.workspace.verify_domain_dns()` (`POST /v3/travel-rule/workspace/domain/dns/`): response `settings.networks.sygna.platform_available`: can now be null ([e9779a0](https://github.com/didit-protocol/sdk-php/commit/e9779a0db0cbfcb198f3fd02d239811535c30189))
* **spec:** `travel_rule.workspace.verify_domain_dns()` (`POST /v3/travel-rule/workspace/domain/dns/`): response `settings.networks.sygna.reason`: can now be null ([e9779a0](https://github.com/didit-protocol/sdk-php/commit/e9779a0db0cbfcb198f3fd02d239811535c30189))
* **spec:** `travel_rule.workspace.verify_domain_dns()` (`POST /v3/travel-rule/workspace/domain/dns/`): response `settings.networks.sygna.routed_30d`: can now be null ([e9779a0](https://github.com/didit-protocol/sdk-php/commit/e9779a0db0cbfcb198f3fd02d239811535c30189))
* **spec:** `travel_rule.workspace.verify_domain_dns()` (`POST /v3/travel-rule/workspace/domain/dns/`): response `settings.networks.sygna.state`: can now be null ([e9779a0](https://github.com/didit-protocol/sdk-php/commit/e9779a0db0cbfcb198f3fd02d239811535c30189))
* **spec:** `travel_rule.workspace.verify_domain_dns()` (`POST /v3/travel-rule/workspace/domain/dns/`): response `settings.networks.sygna.vasps_reachable`: can now be null ([e9779a0](https://github.com/didit-protocol/sdk-php/commit/e9779a0db0cbfcb198f3fd02d239811535c30189))
* **spec:** `travel_rule.workspace.verify_domain_dns()` (`POST /v3/travel-rule/workspace/domain/dns/`): response `settings.networks.trust.connected`: can now be null ([e9779a0](https://github.com/didit-protocol/sdk-php/commit/e9779a0db0cbfcb198f3fd02d239811535c30189))
* **spec:** `travel_rule.workspace.verify_domain_dns()` (`POST /v3/travel-rule/workspace/domain/dns/`): response `settings.networks.trust.platform_available`: can now be null ([e9779a0](https://github.com/didit-protocol/sdk-php/commit/e9779a0db0cbfcb198f3fd02d239811535c30189))
* **spec:** `travel_rule.workspace.verify_domain_dns()` (`POST /v3/travel-rule/workspace/domain/dns/`): response `settings.networks.trust.reason`: can now be null ([e9779a0](https://github.com/didit-protocol/sdk-php/commit/e9779a0db0cbfcb198f3fd02d239811535c30189))
* **spec:** `travel_rule.workspace.verify_domain_dns()` (`POST /v3/travel-rule/workspace/domain/dns/`): response `settings.networks.trust.routed_30d`: can now be null ([e9779a0](https://github.com/didit-protocol/sdk-php/commit/e9779a0db0cbfcb198f3fd02d239811535c30189))
* **spec:** `travel_rule.workspace.verify_domain_dns()` (`POST /v3/travel-rule/workspace/domain/dns/`): response `settings.networks.trust.state`: can now be null ([e9779a0](https://github.com/didit-protocol/sdk-php/commit/e9779a0db0cbfcb198f3fd02d239811535c30189))
* **spec:** `travel_rule.workspace.verify_domain_dns()` (`POST /v3/travel-rule/workspace/domain/dns/`): response `settings.networks.trust.vasps_reachable`: can now be null ([e9779a0](https://github.com/didit-protocol/sdk-php/commit/e9779a0db0cbfcb198f3fd02d239811535c30189))
* **spec:** `travel_rule.workspace.verify_domain_dns()` (`POST /v3/travel-rule/workspace/domain/dns/`): response `settings.networks.verifyvasp.connected`: can now be null ([e9779a0](https://github.com/didit-protocol/sdk-php/commit/e9779a0db0cbfcb198f3fd02d239811535c30189))
* **spec:** `travel_rule.workspace.verify_domain_dns()` (`POST /v3/travel-rule/workspace/domain/dns/`): response `settings.networks.verifyvasp.platform_available`: can now be null ([e9779a0](https://github.com/didit-protocol/sdk-php/commit/e9779a0db0cbfcb198f3fd02d239811535c30189))
* **spec:** `travel_rule.workspace.verify_domain_dns()` (`POST /v3/travel-rule/workspace/domain/dns/`): response `settings.networks.verifyvasp.reason`: can now be null ([e9779a0](https://github.com/didit-protocol/sdk-php/commit/e9779a0db0cbfcb198f3fd02d239811535c30189))
* **spec:** `travel_rule.workspace.verify_domain_dns()` (`POST /v3/travel-rule/workspace/domain/dns/`): response `settings.networks.verifyvasp.routed_30d`: can now be null ([e9779a0](https://github.com/didit-protocol/sdk-php/commit/e9779a0db0cbfcb198f3fd02d239811535c30189))
* **spec:** `travel_rule.workspace.verify_domain_dns()` (`POST /v3/travel-rule/workspace/domain/dns/`): response `settings.networks.verifyvasp.state`: can now be null ([e9779a0](https://github.com/didit-protocol/sdk-php/commit/e9779a0db0cbfcb198f3fd02d239811535c30189))
* **spec:** `travel_rule.workspace.verify_domain_dns()` (`POST /v3/travel-rule/workspace/domain/dns/`): response `settings.networks.verifyvasp.vasps_reachable`: can now be null ([e9779a0](https://github.com/didit-protocol/sdk-php/commit/e9779a0db0cbfcb198f3fd02d239811535c30189))


### Features

* **spec:** sync API spec 2026-11-14 ([e9779a0](https://github.com/didit-protocol/sdk-php/commit/e9779a0db0cbfcb198f3fd02d239811535c30189))

## [2.10.0](https://github.com/didit-protocol/sdk-php/compare/v2.9.0...v2.10.0) (2026-11-13)


### Features

* **spec:** sync API spec 2026-11-13 ([f177ecc](https://github.com/didit-protocol/sdk-php/commit/f177ecc818f01e0c13e1fbb9e3d1ad39814f6651))

## [2.9.0](https://github.com/didit-protocol/sdk-php/compare/v2.8.0...v2.9.0) (2026-11-13)


### Features

* **spec:** sync API spec 2026-11-12 ([6a5bd13](https://github.com/didit-protocol/sdk-php/commit/6a5bd13261092eb5dbe5c35513872806c17112e9))
* **spec:** sync API spec 2026-11-12 ([c8a1a23](https://github.com/didit-protocol/sdk-php/commit/c8a1a23162dd07415ab9f06679e3e98e7cf8e2ef))

## [2.8.0](https://github.com/didit-protocol/sdk-php/compare/v2.7.0...v2.8.0) (2026-11-12)


### API changes that can break typed code

* **spec:** `cases.blueprints.publish()` (`POST /v3/organization/{organization_id}/application/{application_id}/cases/blueprints/{blueprint_uuid}/publish/`): response `content_config`: type changed from any to object ([eb6ad30](https://github.com/didit-protocol/sdk-php/commit/eb6ad3071b0ff70e105c4ddbe35b955dff2e61e9))
* **spec:** `cases.blueprints.publish()` (`POST /v3/organization/{organization_id}/application/{application_id}/cases/blueprints/{blueprint_uuid}/publish/`): response `content_config`: type changed from any to object ([dcd5515](https://github.com/didit-protocol/sdk-php/commit/dcd5515908ce4a3e7bcf13273282d6cc3d4a5ae7))
* **spec:** `cases.blueprints.publish()` (`POST /v3/organization/{organization_id}/application/{application_id}/cases/blueprints/{blueprint_uuid}/publish/`): response `content_config`: type changed from any to object ([6660568](https://github.com/didit-protocol/sdk-php/commit/6660568037526db5d2095d0f715e86b37e1625ce))
* **spec:** `cases.blueprints.publish()` (`POST /v3/organization/{organization_id}/application/{application_id}/cases/blueprints/{blueprint_uuid}/publish/`): response `content_config`: type changed from any to object ([bbfbd45](https://github.com/didit-protocol/sdk-php/commit/bbfbd4567df601e72daf57e1a1e4dcba0a080ee2))
* **spec:** `cases.blueprints.publish()` (`POST /v3/organization/{organization_id}/application/{application_id}/cases/blueprints/{blueprint_uuid}/publish/`): response `content_config`: type changed from any to object ([aae49df](https://github.com/didit-protocol/sdk-php/commit/aae49df3be23a56d0c9f4449b7b682bf86dc9de4))
* **spec:** `cases.blueprints.publish()` (`POST /v3/organization/{organization_id}/application/{application_id}/cases/blueprints/{blueprint_uuid}/publish/`): response `content_config`: type changed from any to object ([33807b3](https://github.com/didit-protocol/sdk-php/commit/33807b3a258131b39145d7f092fba62d47c26abe))
* **spec:** `cases.blueprints.publish()` (`POST /v3/organization/{organization_id}/application/{application_id}/cases/blueprints/{blueprint_uuid}/publish/`): response `content_config`: type changed from any to object ([20737fd](https://github.com/didit-protocol/sdk-php/commit/20737fdafc42ec35b3b46b6bf5df7e746ee09dd7))
* **spec:** `cases.blueprints.publish()` (`POST /v3/organization/{organization_id}/application/{application_id}/cases/blueprints/{blueprint_uuid}/publish/`): response `content_config`: type changed from any to object ([8d4dbc7](https://github.com/didit-protocol/sdk-php/commit/8d4dbc7a0ad7eadd7762fa32cf273c333cfee5ca))
* **spec:** `cases.blueprints.publish()` (`POST /v3/organization/{organization_id}/application/{application_id}/cases/blueprints/{blueprint_uuid}/publish/`): response `content_config`: type changed from any to object ([329f3b1](https://github.com/didit-protocol/sdk-php/commit/329f3b1db77207a8f7b1ca329146835f83a1dc09))
* **spec:** `cases.blueprints.publish()` (`POST /v3/organization/{organization_id}/application/{application_id}/cases/blueprints/{blueprint_uuid}/publish/`): response `content_config`: type changed from any to object ([3275738](https://github.com/didit-protocol/sdk-php/commit/32757381629a87f4330bc1983532fe70fbde7a20))
* **spec:** `cases.blueprints.publish()` (`POST /v3/organization/{organization_id}/application/{application_id}/cases/blueprints/{blueprint_uuid}/publish/`): response `content_config`: type changed from any to object ([8f8df23](https://github.com/didit-protocol/sdk-php/commit/8f8df2375a958f7275a64df03b1ec401af2589ea))
* **spec:** `cases.blueprints.publish()` (`POST /v3/organization/{organization_id}/application/{application_id}/cases/blueprints/{blueprint_uuid}/publish/`): response `content_config`: type changed from any to object ([79edc27](https://github.com/didit-protocol/sdk-php/commit/79edc270c1f782ea8c83fec0a5eecfba1b927f65))
* **spec:** `cases.blueprints.publish()` (`POST /v3/organization/{organization_id}/application/{application_id}/cases/blueprints/{blueprint_uuid}/publish/`): response `content_config`: type changed from any to object ([35f8b18](https://github.com/didit-protocol/sdk-php/commit/35f8b1822044a606bd7e3bf7d0a8211fedd8a574))
* **spec:** `cases.blueprints.publish()` (`POST /v3/organization/{organization_id}/application/{application_id}/cases/blueprints/{blueprint_uuid}/publish/`): response `content_config`: type changed from any to object ([5c9fa4a](https://github.com/didit-protocol/sdk-php/commit/5c9fa4a127f407b216586c60b889a9426479335e))
* **spec:** `cases.blueprints.publish()` (`POST /v3/organization/{organization_id}/application/{application_id}/cases/blueprints/{blueprint_uuid}/publish/`): response `content_config`: type changed from any to object ([d68d91f](https://github.com/didit-protocol/sdk-php/commit/d68d91f81bee443cb9e09b7da2e41a2c70663034))
* **spec:** `cases.blueprints.publish()` (`POST /v3/organization/{organization_id}/application/{application_id}/cases/blueprints/{blueprint_uuid}/publish/`): response `content_config`: type changed from any to object ([9da7d2b](https://github.com/didit-protocol/sdk-php/commit/9da7d2be9d62a77465bf752f2f30a757ae00f189))
* **spec:** `cases.blueprints.publish()` (`POST /v3/organization/{organization_id}/application/{application_id}/cases/blueprints/{blueprint_uuid}/publish/`): response `content_config`: type changed from any to object ([615aebe](https://github.com/didit-protocol/sdk-php/commit/615aebec101c2141e4587fa394f7810d29b58cb8))
* **spec:** `cases.blueprints.publish()` (`POST /v3/organization/{organization_id}/application/{application_id}/cases/blueprints/{blueprint_uuid}/publish/`): response `content_config`: type changed from any to object ([9638e17](https://github.com/didit-protocol/sdk-php/commit/9638e17722b0b8f8ffc0885ebc60262a77e7de35))
* **spec:** `cases.blueprints.publish()` (`POST /v3/organization/{organization_id}/application/{application_id}/cases/blueprints/{blueprint_uuid}/publish/`): response `content_config`: type changed from any to object ([7638038](https://github.com/didit-protocol/sdk-php/commit/7638038c3ad80a3d4555c1fbaa3dec9b76563674))
* **spec:** `cases.blueprints.publish()` (`POST /v3/organization/{organization_id}/application/{application_id}/cases/blueprints/{blueprint_uuid}/publish/`): response `content_config`: type changed from any to object ([8f6cde5](https://github.com/didit-protocol/sdk-php/commit/8f6cde5e302f566987e1bccec941b3a791070d6b))
* **spec:** `cases.blueprints.publish()` (`POST /v3/organization/{organization_id}/application/{application_id}/cases/blueprints/{blueprint_uuid}/publish/`): response `content_config`: type changed from any to object ([48b2c66](https://github.com/didit-protocol/sdk-php/commit/48b2c665cc6ce7bc8b68212948bac23985e5c18e))
* **spec:** `cases.blueprints.publish()` (`POST /v3/organization/{organization_id}/application/{application_id}/cases/blueprints/{blueprint_uuid}/publish/`): response `content_config`: type changed from any to object ([d993208](https://github.com/didit-protocol/sdk-php/commit/d993208388f7d0c46ff254b2b3a3b0823e47db9b))
* **spec:** `cases.blueprints.publish()` (`POST /v3/organization/{organization_id}/application/{application_id}/cases/blueprints/{blueprint_uuid}/publish/`): response `content_config`: type changed from any to object ([8170db8](https://github.com/didit-protocol/sdk-php/commit/8170db836f5848760bc1c176bef8991cc7e35218))
* **spec:** `cases.blueprints.publish()` (`POST /v3/organization/{organization_id}/application/{application_id}/cases/blueprints/{blueprint_uuid}/publish/`): response `content_config`: type changed from any to object ([48b5812](https://github.com/didit-protocol/sdk-php/commit/48b58121ca26b79da6f2e36846dd8cb7512e8504))
* **spec:** `cases.blueprints.publish()` (`POST /v3/organization/{organization_id}/application/{application_id}/cases/blueprints/{blueprint_uuid}/publish/`): response `content_config`: type changed from any to object ([ac38f0d](https://github.com/didit-protocol/sdk-php/commit/ac38f0d5dbf1de4e959629a3baa680f74a275899))
* **spec:** `cases.blueprints.publish()` (`POST /v3/organization/{organization_id}/application/{application_id}/cases/blueprints/{blueprint_uuid}/publish/`): response `content_config`: type changed from any to object ([d09c7d1](https://github.com/didit-protocol/sdk-php/commit/d09c7d11569b3afd3f8194cbc84929f532933758))
* **spec:** `cases.blueprints.publish()` (`POST /v3/organization/{organization_id}/application/{application_id}/cases/blueprints/{blueprint_uuid}/publish/`): response `content_config`: type changed from any to object ([038c7b0](https://github.com/didit-protocol/sdk-php/commit/038c7b034014c89578d05ab09cea0d98d5eea9d0))
* **spec:** `cases.blueprints.publish()` (`POST /v3/organization/{organization_id}/application/{application_id}/cases/blueprints/{blueprint_uuid}/publish/`): response `content_config`: type changed from any to object ([012e2c4](https://github.com/didit-protocol/sdk-php/commit/012e2c40a01495175e514e078bb1f1cc5b1bc6b9))
* **spec:** `cases.blueprints.publish()` (`POST /v3/organization/{organization_id}/application/{application_id}/cases/blueprints/{blueprint_uuid}/publish/`): response `content_config`: type changed from any to object ([9498b41](https://github.com/didit-protocol/sdk-php/commit/9498b41b554a30ba1e924739c118d9980d273a85))
* **spec:** `cases.blueprints.publish()` (`POST /v3/organization/{organization_id}/application/{application_id}/cases/blueprints/{blueprint_uuid}/publish/`): response `content_config`: type changed from any to object ([5989f2b](https://github.com/didit-protocol/sdk-php/commit/5989f2b3ae091ea6a450564066a877dbd86fe1b3))
* **spec:** `cases.create()` (`POST /v3/organization/{organization_id}/application/{application_id}/cases/`): request body `links[].entity_type`: now required ([eb6ad30](https://github.com/didit-protocol/sdk-php/commit/eb6ad3071b0ff70e105c4ddbe35b955dff2e61e9))
* **spec:** `cases.create()` (`POST /v3/organization/{organization_id}/application/{application_id}/cases/`): request body `links[].entity_type`: now required ([dcd5515](https://github.com/didit-protocol/sdk-php/commit/dcd5515908ce4a3e7bcf13273282d6cc3d4a5ae7))
* **spec:** `cases.create()` (`POST /v3/organization/{organization_id}/application/{application_id}/cases/`): request body `links[].entity_type`: now required ([6660568](https://github.com/didit-protocol/sdk-php/commit/6660568037526db5d2095d0f715e86b37e1625ce))
* **spec:** `cases.create()` (`POST /v3/organization/{organization_id}/application/{application_id}/cases/`): request body `links[].entity_type`: now required ([bbfbd45](https://github.com/didit-protocol/sdk-php/commit/bbfbd4567df601e72daf57e1a1e4dcba0a080ee2))
* **spec:** `cases.create()` (`POST /v3/organization/{organization_id}/application/{application_id}/cases/`): request body `links[].entity_type`: now required ([aae49df](https://github.com/didit-protocol/sdk-php/commit/aae49df3be23a56d0c9f4449b7b682bf86dc9de4))
* **spec:** `cases.create()` (`POST /v3/organization/{organization_id}/application/{application_id}/cases/`): request body `links[].entity_type`: now required ([33807b3](https://github.com/didit-protocol/sdk-php/commit/33807b3a258131b39145d7f092fba62d47c26abe))
* **spec:** `cases.create()` (`POST /v3/organization/{organization_id}/application/{application_id}/cases/`): request body `links[].entity_type`: now required ([20737fd](https://github.com/didit-protocol/sdk-php/commit/20737fdafc42ec35b3b46b6bf5df7e746ee09dd7))
* **spec:** `cases.create()` (`POST /v3/organization/{organization_id}/application/{application_id}/cases/`): request body `links[].entity_type`: now required ([8d4dbc7](https://github.com/didit-protocol/sdk-php/commit/8d4dbc7a0ad7eadd7762fa32cf273c333cfee5ca))
* **spec:** `cases.create()` (`POST /v3/organization/{organization_id}/application/{application_id}/cases/`): request body `links[].entity_type`: now required ([329f3b1](https://github.com/didit-protocol/sdk-php/commit/329f3b1db77207a8f7b1ca329146835f83a1dc09))
* **spec:** `cases.create()` (`POST /v3/organization/{organization_id}/application/{application_id}/cases/`): request body `links[].entity_type`: now required ([3275738](https://github.com/didit-protocol/sdk-php/commit/32757381629a87f4330bc1983532fe70fbde7a20))
* **spec:** `cases.create()` (`POST /v3/organization/{organization_id}/application/{application_id}/cases/`): request body `links[].entity_type`: now required ([8f8df23](https://github.com/didit-protocol/sdk-php/commit/8f8df2375a958f7275a64df03b1ec401af2589ea))
* **spec:** `cases.create()` (`POST /v3/organization/{organization_id}/application/{application_id}/cases/`): request body `links[].entity_type`: now required ([79edc27](https://github.com/didit-protocol/sdk-php/commit/79edc270c1f782ea8c83fec0a5eecfba1b927f65))
* **spec:** `cases.create()` (`POST /v3/organization/{organization_id}/application/{application_id}/cases/`): request body `links[].entity_type`: now required ([35f8b18](https://github.com/didit-protocol/sdk-php/commit/35f8b1822044a606bd7e3bf7d0a8211fedd8a574))
* **spec:** `cases.create()` (`POST /v3/organization/{organization_id}/application/{application_id}/cases/`): request body `links[].entity_type`: now required ([5c9fa4a](https://github.com/didit-protocol/sdk-php/commit/5c9fa4a127f407b216586c60b889a9426479335e))
* **spec:** `cases.create()` (`POST /v3/organization/{organization_id}/application/{application_id}/cases/`): request body `links[].entity_type`: now required ([d68d91f](https://github.com/didit-protocol/sdk-php/commit/d68d91f81bee443cb9e09b7da2e41a2c70663034))
* **spec:** `cases.create()` (`POST /v3/organization/{organization_id}/application/{application_id}/cases/`): request body `links[].entity_type`: now required ([9da7d2b](https://github.com/didit-protocol/sdk-php/commit/9da7d2be9d62a77465bf752f2f30a757ae00f189))
* **spec:** `cases.create()` (`POST /v3/organization/{organization_id}/application/{application_id}/cases/`): request body `links[].entity_type`: now required ([615aebe](https://github.com/didit-protocol/sdk-php/commit/615aebec101c2141e4587fa394f7810d29b58cb8))
* **spec:** `cases.create()` (`POST /v3/organization/{organization_id}/application/{application_id}/cases/`): request body `links[].entity_type`: now required ([9638e17](https://github.com/didit-protocol/sdk-php/commit/9638e17722b0b8f8ffc0885ebc60262a77e7de35))
* **spec:** `cases.create()` (`POST /v3/organization/{organization_id}/application/{application_id}/cases/`): request body `links[].entity_type`: now required ([7638038](https://github.com/didit-protocol/sdk-php/commit/7638038c3ad80a3d4555c1fbaa3dec9b76563674))
* **spec:** `cases.create()` (`POST /v3/organization/{organization_id}/application/{application_id}/cases/`): request body `links[].entity_type`: now required ([8f6cde5](https://github.com/didit-protocol/sdk-php/commit/8f6cde5e302f566987e1bccec941b3a791070d6b))
* **spec:** `cases.create()` (`POST /v3/organization/{organization_id}/application/{application_id}/cases/`): request body `links[].entity_type`: now required ([48b2c66](https://github.com/didit-protocol/sdk-php/commit/48b2c665cc6ce7bc8b68212948bac23985e5c18e))
* **spec:** `cases.create()` (`POST /v3/organization/{organization_id}/application/{application_id}/cases/`): request body `links[].entity_type`: now required ([d993208](https://github.com/didit-protocol/sdk-php/commit/d993208388f7d0c46ff254b2b3a3b0823e47db9b))
* **spec:** `cases.create()` (`POST /v3/organization/{organization_id}/application/{application_id}/cases/`): request body `links[].entity_type`: now required ([8170db8](https://github.com/didit-protocol/sdk-php/commit/8170db836f5848760bc1c176bef8991cc7e35218))
* **spec:** `cases.create()` (`POST /v3/organization/{organization_id}/application/{application_id}/cases/`): request body `links[].entity_type`: now required ([48b5812](https://github.com/didit-protocol/sdk-php/commit/48b58121ca26b79da6f2e36846dd8cb7512e8504))
* **spec:** `cases.create()` (`POST /v3/organization/{organization_id}/application/{application_id}/cases/`): request body `links[].entity_type`: now required ([ac38f0d](https://github.com/didit-protocol/sdk-php/commit/ac38f0d5dbf1de4e959629a3baa680f74a275899))
* **spec:** `cases.create()` (`POST /v3/organization/{organization_id}/application/{application_id}/cases/`): request body `links[].entity_type`: now required ([d09c7d1](https://github.com/didit-protocol/sdk-php/commit/d09c7d11569b3afd3f8194cbc84929f532933758))
* **spec:** `cases.create()` (`POST /v3/organization/{organization_id}/application/{application_id}/cases/`): request body `links[].entity_type`: now required ([038c7b0](https://github.com/didit-protocol/sdk-php/commit/038c7b034014c89578d05ab09cea0d98d5eea9d0))
* **spec:** `cases.create()` (`POST /v3/organization/{organization_id}/application/{application_id}/cases/`): request body `links[].entity_type`: now required ([012e2c4](https://github.com/didit-protocol/sdk-php/commit/012e2c40a01495175e514e078bb1f1cc5b1bc6b9))
* **spec:** `cases.create()` (`POST /v3/organization/{organization_id}/application/{application_id}/cases/`): request body `links[].entity_type`: now required ([9498b41](https://github.com/didit-protocol/sdk-php/commit/9498b41b554a30ba1e924739c118d9980d273a85))
* **spec:** `cases.create()` (`POST /v3/organization/{organization_id}/application/{application_id}/cases/`): request body `links[].entity_type`: now required ([5989f2b](https://github.com/didit-protocol/sdk-php/commit/5989f2b3ae091ea6a450564066a877dbd86fe1b3))
* **spec:** `cases.create()` (`POST /v3/organization/{organization_id}/application/{application_id}/cases/`): request body `links[].entity_uuid`: now required ([eb6ad30](https://github.com/didit-protocol/sdk-php/commit/eb6ad3071b0ff70e105c4ddbe35b955dff2e61e9))
* **spec:** `cases.create()` (`POST /v3/organization/{organization_id}/application/{application_id}/cases/`): request body `links[].entity_uuid`: now required ([dcd5515](https://github.com/didit-protocol/sdk-php/commit/dcd5515908ce4a3e7bcf13273282d6cc3d4a5ae7))
* **spec:** `cases.create()` (`POST /v3/organization/{organization_id}/application/{application_id}/cases/`): request body `links[].entity_uuid`: now required ([6660568](https://github.com/didit-protocol/sdk-php/commit/6660568037526db5d2095d0f715e86b37e1625ce))
* **spec:** `cases.create()` (`POST /v3/organization/{organization_id}/application/{application_id}/cases/`): request body `links[].entity_uuid`: now required ([bbfbd45](https://github.com/didit-protocol/sdk-php/commit/bbfbd4567df601e72daf57e1a1e4dcba0a080ee2))
* **spec:** `cases.create()` (`POST /v3/organization/{organization_id}/application/{application_id}/cases/`): request body `links[].entity_uuid`: now required ([aae49df](https://github.com/didit-protocol/sdk-php/commit/aae49df3be23a56d0c9f4449b7b682bf86dc9de4))
* **spec:** `cases.create()` (`POST /v3/organization/{organization_id}/application/{application_id}/cases/`): request body `links[].entity_uuid`: now required ([33807b3](https://github.com/didit-protocol/sdk-php/commit/33807b3a258131b39145d7f092fba62d47c26abe))
* **spec:** `cases.create()` (`POST /v3/organization/{organization_id}/application/{application_id}/cases/`): request body `links[].entity_uuid`: now required ([20737fd](https://github.com/didit-protocol/sdk-php/commit/20737fdafc42ec35b3b46b6bf5df7e746ee09dd7))
* **spec:** `cases.create()` (`POST /v3/organization/{organization_id}/application/{application_id}/cases/`): request body `links[].entity_uuid`: now required ([8d4dbc7](https://github.com/didit-protocol/sdk-php/commit/8d4dbc7a0ad7eadd7762fa32cf273c333cfee5ca))
* **spec:** `cases.create()` (`POST /v3/organization/{organization_id}/application/{application_id}/cases/`): request body `links[].entity_uuid`: now required ([329f3b1](https://github.com/didit-protocol/sdk-php/commit/329f3b1db77207a8f7b1ca329146835f83a1dc09))
* **spec:** `cases.create()` (`POST /v3/organization/{organization_id}/application/{application_id}/cases/`): request body `links[].entity_uuid`: now required ([3275738](https://github.com/didit-protocol/sdk-php/commit/32757381629a87f4330bc1983532fe70fbde7a20))
* **spec:** `cases.create()` (`POST /v3/organization/{organization_id}/application/{application_id}/cases/`): request body `links[].entity_uuid`: now required ([8f8df23](https://github.com/didit-protocol/sdk-php/commit/8f8df2375a958f7275a64df03b1ec401af2589ea))
* **spec:** `cases.create()` (`POST /v3/organization/{organization_id}/application/{application_id}/cases/`): request body `links[].entity_uuid`: now required ([79edc27](https://github.com/didit-protocol/sdk-php/commit/79edc270c1f782ea8c83fec0a5eecfba1b927f65))
* **spec:** `cases.create()` (`POST /v3/organization/{organization_id}/application/{application_id}/cases/`): request body `links[].entity_uuid`: now required ([35f8b18](https://github.com/didit-protocol/sdk-php/commit/35f8b1822044a606bd7e3bf7d0a8211fedd8a574))
* **spec:** `cases.create()` (`POST /v3/organization/{organization_id}/application/{application_id}/cases/`): request body `links[].entity_uuid`: now required ([5c9fa4a](https://github.com/didit-protocol/sdk-php/commit/5c9fa4a127f407b216586c60b889a9426479335e))
* **spec:** `cases.create()` (`POST /v3/organization/{organization_id}/application/{application_id}/cases/`): request body `links[].entity_uuid`: now required ([d68d91f](https://github.com/didit-protocol/sdk-php/commit/d68d91f81bee443cb9e09b7da2e41a2c70663034))
* **spec:** `cases.create()` (`POST /v3/organization/{organization_id}/application/{application_id}/cases/`): request body `links[].entity_uuid`: now required ([9da7d2b](https://github.com/didit-protocol/sdk-php/commit/9da7d2be9d62a77465bf752f2f30a757ae00f189))
* **spec:** `cases.create()` (`POST /v3/organization/{organization_id}/application/{application_id}/cases/`): request body `links[].entity_uuid`: now required ([615aebe](https://github.com/didit-protocol/sdk-php/commit/615aebec101c2141e4587fa394f7810d29b58cb8))
* **spec:** `cases.create()` (`POST /v3/organization/{organization_id}/application/{application_id}/cases/`): request body `links[].entity_uuid`: now required ([9638e17](https://github.com/didit-protocol/sdk-php/commit/9638e17722b0b8f8ffc0885ebc60262a77e7de35))
* **spec:** `cases.create()` (`POST /v3/organization/{organization_id}/application/{application_id}/cases/`): request body `links[].entity_uuid`: now required ([7638038](https://github.com/didit-protocol/sdk-php/commit/7638038c3ad80a3d4555c1fbaa3dec9b76563674))
* **spec:** `cases.create()` (`POST /v3/organization/{organization_id}/application/{application_id}/cases/`): request body `links[].entity_uuid`: now required ([8f6cde5](https://github.com/didit-protocol/sdk-php/commit/8f6cde5e302f566987e1bccec941b3a791070d6b))
* **spec:** `cases.create()` (`POST /v3/organization/{organization_id}/application/{application_id}/cases/`): request body `links[].entity_uuid`: now required ([48b2c66](https://github.com/didit-protocol/sdk-php/commit/48b2c665cc6ce7bc8b68212948bac23985e5c18e))
* **spec:** `cases.create()` (`POST /v3/organization/{organization_id}/application/{application_id}/cases/`): request body `links[].entity_uuid`: now required ([d993208](https://github.com/didit-protocol/sdk-php/commit/d993208388f7d0c46ff254b2b3a3b0823e47db9b))
* **spec:** `cases.create()` (`POST /v3/organization/{organization_id}/application/{application_id}/cases/`): request body `links[].entity_uuid`: now required ([8170db8](https://github.com/didit-protocol/sdk-php/commit/8170db836f5848760bc1c176bef8991cc7e35218))
* **spec:** `cases.create()` (`POST /v3/organization/{organization_id}/application/{application_id}/cases/`): request body `links[].entity_uuid`: now required ([48b5812](https://github.com/didit-protocol/sdk-php/commit/48b58121ca26b79da6f2e36846dd8cb7512e8504))
* **spec:** `cases.create()` (`POST /v3/organization/{organization_id}/application/{application_id}/cases/`): request body `links[].entity_uuid`: now required ([ac38f0d](https://github.com/didit-protocol/sdk-php/commit/ac38f0d5dbf1de4e959629a3baa680f74a275899))
* **spec:** `cases.create()` (`POST /v3/organization/{organization_id}/application/{application_id}/cases/`): request body `links[].entity_uuid`: now required ([d09c7d1](https://github.com/didit-protocol/sdk-php/commit/d09c7d11569b3afd3f8194cbc84929f532933758))
* **spec:** `cases.create()` (`POST /v3/organization/{organization_id}/application/{application_id}/cases/`): request body `links[].entity_uuid`: now required ([038c7b0](https://github.com/didit-protocol/sdk-php/commit/038c7b034014c89578d05ab09cea0d98d5eea9d0))
* **spec:** `cases.create()` (`POST /v3/organization/{organization_id}/application/{application_id}/cases/`): request body `links[].entity_uuid`: now required ([012e2c4](https://github.com/didit-protocol/sdk-php/commit/012e2c40a01495175e514e078bb1f1cc5b1bc6b9))
* **spec:** `cases.create()` (`POST /v3/organization/{organization_id}/application/{application_id}/cases/`): request body `links[].entity_uuid`: now required ([9498b41](https://github.com/didit-protocol/sdk-php/commit/9498b41b554a30ba1e924739c118d9980d273a85))
* **spec:** `cases.create()` (`POST /v3/organization/{organization_id}/application/{application_id}/cases/`): request body `links[].entity_uuid`: now required ([5989f2b](https://github.com/didit-protocol/sdk-php/commit/5989f2b3ae091ea6a450564066a877dbd86fe1b3))


### Features

* **spec:** sync API spec 2026-11-11 ([eb6ad30](https://github.com/didit-protocol/sdk-php/commit/eb6ad3071b0ff70e105c4ddbe35b955dff2e61e9))
* **spec:** sync API spec 2026-11-11 ([dcd5515](https://github.com/didit-protocol/sdk-php/commit/dcd5515908ce4a3e7bcf13273282d6cc3d4a5ae7))
* **spec:** sync API spec 2026-11-11 ([6660568](https://github.com/didit-protocol/sdk-php/commit/6660568037526db5d2095d0f715e86b37e1625ce))
* **spec:** sync API spec 2026-11-11 ([bbfbd45](https://github.com/didit-protocol/sdk-php/commit/bbfbd4567df601e72daf57e1a1e4dcba0a080ee2))
* **spec:** sync API spec 2026-11-11 ([aae49df](https://github.com/didit-protocol/sdk-php/commit/aae49df3be23a56d0c9f4449b7b682bf86dc9de4))
* **spec:** sync API spec 2026-11-11 ([33807b3](https://github.com/didit-protocol/sdk-php/commit/33807b3a258131b39145d7f092fba62d47c26abe))
* **spec:** sync API spec 2026-11-11 ([20737fd](https://github.com/didit-protocol/sdk-php/commit/20737fdafc42ec35b3b46b6bf5df7e746ee09dd7))
* **spec:** sync API spec 2026-11-11 ([8d4dbc7](https://github.com/didit-protocol/sdk-php/commit/8d4dbc7a0ad7eadd7762fa32cf273c333cfee5ca))
* **spec:** sync API spec 2026-11-11 ([329f3b1](https://github.com/didit-protocol/sdk-php/commit/329f3b1db77207a8f7b1ca329146835f83a1dc09))
* **spec:** sync API spec 2026-11-11 ([3275738](https://github.com/didit-protocol/sdk-php/commit/32757381629a87f4330bc1983532fe70fbde7a20))
* **spec:** sync API spec 2026-11-11 ([8f8df23](https://github.com/didit-protocol/sdk-php/commit/8f8df2375a958f7275a64df03b1ec401af2589ea))
* **spec:** sync API spec 2026-11-11 ([79edc27](https://github.com/didit-protocol/sdk-php/commit/79edc270c1f782ea8c83fec0a5eecfba1b927f65))
* **spec:** sync API spec 2026-11-11 ([35f8b18](https://github.com/didit-protocol/sdk-php/commit/35f8b1822044a606bd7e3bf7d0a8211fedd8a574))
* **spec:** sync API spec 2026-11-11 ([5c9fa4a](https://github.com/didit-protocol/sdk-php/commit/5c9fa4a127f407b216586c60b889a9426479335e))
* **spec:** sync API spec 2026-11-11 ([d68d91f](https://github.com/didit-protocol/sdk-php/commit/d68d91f81bee443cb9e09b7da2e41a2c70663034))
* **spec:** sync API spec 2026-11-11 ([9da7d2b](https://github.com/didit-protocol/sdk-php/commit/9da7d2be9d62a77465bf752f2f30a757ae00f189))
* **spec:** sync API spec 2026-11-11 ([615aebe](https://github.com/didit-protocol/sdk-php/commit/615aebec101c2141e4587fa394f7810d29b58cb8))
* **spec:** sync API spec 2026-11-11 ([9638e17](https://github.com/didit-protocol/sdk-php/commit/9638e17722b0b8f8ffc0885ebc60262a77e7de35))
* **spec:** sync API spec 2026-11-11 ([7638038](https://github.com/didit-protocol/sdk-php/commit/7638038c3ad80a3d4555c1fbaa3dec9b76563674))
* **spec:** sync API spec 2026-11-11 ([8f6cde5](https://github.com/didit-protocol/sdk-php/commit/8f6cde5e302f566987e1bccec941b3a791070d6b))
* **spec:** sync API spec 2026-11-11 ([48b2c66](https://github.com/didit-protocol/sdk-php/commit/48b2c665cc6ce7bc8b68212948bac23985e5c18e))
* **spec:** sync API spec 2026-11-11 ([d993208](https://github.com/didit-protocol/sdk-php/commit/d993208388f7d0c46ff254b2b3a3b0823e47db9b))
* **spec:** sync API spec 2026-11-11 ([8170db8](https://github.com/didit-protocol/sdk-php/commit/8170db836f5848760bc1c176bef8991cc7e35218))
* **spec:** sync API spec 2026-11-11 ([48b5812](https://github.com/didit-protocol/sdk-php/commit/48b58121ca26b79da6f2e36846dd8cb7512e8504))
* **spec:** sync API spec 2026-11-11 ([ac38f0d](https://github.com/didit-protocol/sdk-php/commit/ac38f0d5dbf1de4e959629a3baa680f74a275899))
* **spec:** sync API spec 2026-11-11 ([d09c7d1](https://github.com/didit-protocol/sdk-php/commit/d09c7d11569b3afd3f8194cbc84929f532933758))
* **spec:** sync API spec 2026-11-11 ([038c7b0](https://github.com/didit-protocol/sdk-php/commit/038c7b034014c89578d05ab09cea0d98d5eea9d0))
* **spec:** sync API spec 2026-11-11 ([012e2c4](https://github.com/didit-protocol/sdk-php/commit/012e2c40a01495175e514e078bb1f1cc5b1bc6b9))
* **spec:** sync API spec 2026-11-11 ([9498b41](https://github.com/didit-protocol/sdk-php/commit/9498b41b554a30ba1e924739c118d9980d273a85))
* **spec:** sync API spec 2026-11-11 ([5989f2b](https://github.com/didit-protocol/sdk-php/commit/5989f2b3ae091ea6a450564066a877dbd86fe1b3))

## [2.7.0](https://github.com/didit-protocol/sdk-php/compare/v2.6.0...v2.7.0) (2026-11-11)


### Features

* **spec:** sync API spec 2026-11-10 ([cf3b411](https://github.com/didit-protocol/sdk-php/commit/cf3b4118a27caa7dc861b5fe6a676c18df1fd7cd))

## [2.6.0](https://github.com/didit-protocol/sdk-php/compare/v2.5.0...v2.6.0) (2026-11-10)


### Features

* **spec:** sync API spec 2026-11-10 ([1be40af](https://github.com/didit-protocol/sdk-php/commit/1be40af29482da675812405d4abb58b8962bb84f))

## [2.5.0](https://github.com/didit-protocol/sdk-php/compare/v2.4.0...v2.5.0) (2026-11-10)


### Features

* **spec:** sync API spec 2026-11-10 ([9aa028a](https://github.com/didit-protocol/sdk-php/commit/9aa028a9f8c7c43ed6a7b7648e81d18ac5776b27))

## [2.4.0](https://github.com/didit-protocol/sdk-php/compare/v2.3.0...v2.4.0) (2026-11-10)


### Features

* **spec:** sync API spec 2026-11-10 ([05f0c46](https://github.com/didit-protocol/sdk-php/commit/05f0c4645282475761c015fb6a2c62694a81b6d3))

## [2.3.0](https://github.com/didit-protocol/sdk-php/compare/v2.2.0...v2.3.0) (2026-11-09)


### Features

* **spec:** sync API spec 2026-11-09 ([57ce36a](https://github.com/didit-protocol/sdk-php/commit/57ce36af8a44048d7a3fac3831f8138e7b89b3cf))

## [2.2.0](https://github.com/didit-protocol/sdk-php/compare/v2.1.1...v2.2.0) (2026-11-07)


### Features

* **spec:** sync API spec 2026-11-07 ([4bb72ff](https://github.com/didit-protocol/sdk-php/commit/4bb72ff498302d3290b48636daad3f668ea9650b))

## [2.1.1](https://github.com/didit-protocol/sdk-php/compare/v2.1.0...v2.1.1) (2026-11-06)


### Miscellaneous Chores

* **spec:** sync API spec 2026-11-06 ([a85b77d](https://github.com/didit-protocol/sdk-php/commit/a85b77dc3acc505459b65d7bfd138de58c27a805))
* **spec:** sync API spec 2026-11-06 ([6941dde](https://github.com/didit-protocol/sdk-php/commit/6941dde4930fbffffeb73d82059731696371bd45))

## [2.1.0](https://github.com/didit-protocol/sdk-php/compare/v2.0.0...v2.1.0) (2026-11-05)


### Features

* **spec:** sync API spec 2026-11-05 (application data location) ([5e905fc](https://github.com/didit-protocol/sdk-php/commit/5e905fc348767a763e265f5a34c67c72003ab157))

## [2.0.0](https://github.com/didit-protocol/sdk-php/compare/v1.0.1...v2.0.0) (2026-11-05)


### ⚠ BREAKING CHANGES

* **spec:** the API spec sync changes the SDK surface.
    - `email.assess_risk()` (`POST /v3/email/risk/`): response 200 `email.email_intelligence.reason_codes[]`: type changed from string to object
    - `phone.assess_risk()` (`POST /v3/phone/risk/`): response 200 `phone.phone_intelligence.reason_codes[]`: type changed from string to object

### Bug Fixes

* support Guzzle 7 and 8 in transport classification and tests ([0fe656c](https://github.com/didit-protocol/sdk-php/commit/0fe656ce894bf833e1961d45bdccc1dcc092a7fe))


### Miscellaneous Chores

* **deps-dev:** Update guzzlehttp/guzzle requirement ([0de2587](https://github.com/didit-protocol/sdk-php/commit/0de258791689f191e6e05e2335dc40034a13bca8))
* **deps-dev:** Update guzzlehttp/guzzle requirement from ^7.8 to ^7.8 || ^8.0 in the dev-tools group ([9d76c89](https://github.com/didit-protocol/sdk-php/commit/9d76c89b8863433c92cd347c680f4d296e02d26c))
* merge main ([16d41f2](https://github.com/didit-protocol/sdk-php/commit/16d41f290932c4d43850cd678898e1aa61e7065c))
* **spec:** sync API spec 2026-11-04 ([3c55001](https://github.com/didit-protocol/sdk-php/commit/3c55001addec6eecd70120ab346f87a81d8423c1))
* **spec:** sync API spec 2026-11-04 ([8af66c0](https://github.com/didit-protocol/sdk-php/commit/8af66c0bdfdc0a24759b253de326405f5f28bbe5))
* **spec:** sync API spec 2026-11-05 ([555abc6](https://github.com/didit-protocol/sdk-php/commit/555abc659a260c8fe7c259fde819290590032539))
* **spec:** sync API spec 2026-11-05 ([2f81f04](https://github.com/didit-protocol/sdk-php/commit/2f81f04a20260ad91bd59e048a198d6d9dd9ac0b))

## [1.0.1](https://github.com/didit-protocol/sdk-php/compare/v1.0.0...v1.0.1) (2026-10-29)


### Bug Fixes

* **release:** tag releases as v1.0.0 and stop pinning tests to 0.1.0 ([#15](https://github.com/didit-protocol/sdk-php/issues/15)) ([39f33fd](https://github.com/didit-protocol/sdk-php/commit/39f33fd85107a5c6554267c81c3a986cfda91632))


### Miscellaneous Chores

* release 1.0.1 ([fa87574](https://github.com/didit-protocol/sdk-php/commit/fa8757401b581cee9498f29efee06bcba5357a59))

## [1.0.0](https://github.com/didit-protocol/sdk-php/compare/didit-protocol/sdk-php-v0.1.0...didit-protocol/sdk-php-v1.0.0) (2026-10-29)


### ⚠ BREAKING CHANGES

* **spec:** sync API spec 2026-10-23

### Features

* add bank.account_check (POST /v3/bank/account-check/) and bank_verifications on the decision ([3acd01d](https://github.com/didit-protocol/sdk-php/commit/3acd01df9b51b05f8c24174b1a9e0e33159b4353))
* **spec:** sync API spec 2026-10-23 ([370ec24](https://github.com/didit-protocol/sdk-php/commit/370ec24727bd1f80893095e83db6c70192ce5164))
* **spec:** sync API spec 2026-10-27 ([#12](https://github.com/didit-protocol/sdk-php/issues/12)) ([61fa406](https://github.com/didit-protocol/sdk-php/commit/61fa406bd33652030be038292b9b1b8de41e20b5))


### Miscellaneous Chores

* **deps:** ignore dependabot major that breaks the promised language floor ([#10](https://github.com/didit-protocol/sdk-php/issues/10)) ([ad7ee46](https://github.com/didit-protocol/sdk-php/commit/ad7ee46510070e87b8bea6d6841488b9a5d3df72))
* release 1.0.0 ([3be7314](https://github.com/didit-protocol/sdk-php/commit/3be7314382d0fbfb6901ba1abe68af148e6875ae))
* seed sdk-php with the shared design contract and API spec ([f8278bc](https://github.com/didit-protocol/sdk-php/commit/f8278bc8a00f1f7b7844b9859cd7d59d7a50c178))
* **spec:** sync API spec 2026-10-25 ([#7](https://github.com/didit-protocol/sdk-php/issues/7)) ([dfe6980](https://github.com/didit-protocol/sdk-php/commit/dfe69806d5ee9de03d8c7326295faaa13bc2427b))
* **spec:** sync API spec 2026-10-29 ([#13](https://github.com/didit-protocol/sdk-php/issues/13)) ([c85dc29](https://github.com/didit-protocol/sdk-php/commit/c85dc29c4e6a009873e97fb2f71686ac255d0f11))
