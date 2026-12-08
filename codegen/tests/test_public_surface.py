"""Public schema fields and generated ownership boundaries."""
import json
import unittest

from helpers import REPO
from didit_codegen.generate import MARKER

FORBIDDEN_FIELDS = frozenset({"deleted_at", "is_deleted", "supplier_id", "supplier_name"})
ANNOTATION_KEYS = frozenset({"example", "examples", "default"})
SCHEMA_MAP_KEYS = frozenset({"properties", "patternProperties", "dependentSchemas", "$defs", "definitions", "schemas"})


def _find_forbidden_fields(node, path: str, *, is_schema_map: bool = False) -> list[tuple[str, list[str]]]:
    findings: list[tuple[str, list[str]]] = []
    if isinstance(node, dict):
        if is_schema_map:
            for name, subschema in node.items():
                findings.extend(_find_forbidden_fields(subschema, f"{path}/{name}"))
            return findings
        properties = node.get("properties")
        if isinstance(properties, dict):
            hits = sorted(FORBIDDEN_FIELDS.intersection(properties))
            if hits:
                findings.append((path, hits))
        for key, value in node.items():
            if key in ANNOTATION_KEYS:
                continue
            findings.extend(
                _find_forbidden_fields(
                    value,
                    f"{path}/{key}",
                    is_schema_map=(key in SCHEMA_MAP_KEYS),
                )
            )
    elif isinstance(node, list):
        for index, item in enumerate(node):
            findings.extend(_find_forbidden_fields(item, f"{path}/{index}"))
    return findings


class PublicSurfaceTest(unittest.TestCase):
    def test_each_generated_file_identifies_its_owner(self):
        files = [REPO / "src" / name for name in ("Params.php", "DiditClient.php")]
        for directory in ("src/Types", "src/Resources", "tests/Generated"):
            files.extend((REPO / directory).rglob("*.php"))
        for path in files:
            self.assertIn(MARKER, path.read_text("utf-8")[:200], str(path))

    def test_public_schemas_omit_internal_storage_and_supplier_identifiers(self):
        for filename in ("verification.json", "account.json", "authentication.json"):
            document = json.loads((REPO / "openapi" / filename).read_text("utf-8"))
            self.assertEqual([], _find_forbidden_fields(document, filename))

    def test_forbidden_field_walker_inspects_properties_named_after_keywords(self):
        schema = {
            "type": "object",
            "example": {"properties": {"deleted_at": "2026-01-01"}},
            "examples": [{"properties": {"supplier_id": "sup_1"}}],
            "default": {"properties": {"is_deleted": False}},
            "properties": {
                "example": {
                    "type": "object",
                    "properties": {"supplier_id": {"type": "string"}},
                },
                "examples": {
                    "type": "object",
                    "properties": {"supplier_name": {"type": "string"}},
                },
                "default": {
                    "type": "object",
                    "properties": {"deleted_at": {"type": "string"}},
                },
                "properties": {
                    "type": "object",
                    "properties": {"is_deleted": {"type": "boolean"}},
                },
            },
        }
        self.assertEqual(
            [
                ("root/properties/example", ["supplier_id"]),
                ("root/properties/examples", ["supplier_name"]),
                ("root/properties/default", ["deleted_at"]),
                ("root/properties/properties", ["is_deleted"]),
            ],
            _find_forbidden_fields(schema, "root"),
        )
