"""Public schema fields and generated ownership boundaries."""
import json
import unittest

from helpers import REPO
from didit_codegen.generate import MARKER


class PublicSurfaceTest(unittest.TestCase):
    def test_each_generated_file_identifies_its_owner(self):
        files = [REPO / "src" / name for name in ("Params.php", "DiditClient.php")]
        for directory in ("src/Types", "src/Resources", "tests/Generated"):
            files.extend((REPO / directory).rglob("*.php"))
        for path in files:
            self.assertIn(MARKER, path.read_text("utf-8")[:200], str(path))

    def test_public_schemas_omit_internal_storage_and_supplier_identifiers(self):
        forbidden = {"deleted_at", "is_deleted", "supplier_id", "supplier_name"}

        def check(schema, path):
            if isinstance(schema, dict):
                properties = schema.get("properties", {})
                self.assertFalse(forbidden.intersection(properties), path)
                for key, value in schema.items():
                    if key not in {"examples", "example", "default"}:
                        check(value, f"{path}/{key}")
            elif isinstance(schema, list):
                for index, item in enumerate(schema):
                    check(item, f"{path}/{index}")

        for filename in ("verification.json", "account.json", "authentication.json"):
            document = json.loads((REPO / "openapi" / filename).read_text("utf-8"))
            check(document, filename)
