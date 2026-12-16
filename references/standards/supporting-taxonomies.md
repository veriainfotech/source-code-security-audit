# Supporting technical taxonomies

These classify and describe weaknesses, attacks and vulnerabilities. They are **not compliance standards**: there is no
"CWE compliance" result, and they do not appear in compliance result counts.

| Taxonomy          | Use                                     | Rule                                                                                                                                                                          |
|-------------------|-----------------------------------------|-------------------------------------------------------------------------------------------------------------------------------------------------------------------------------|
| CWE               | Weakness type of every finding          | Required. Use the most specific correct Base or Variant entry; avoid broad classes such as CWE-20 when a precise one fits. `https://cwe.mitre.org/data/definitions/<id>.html` |
| CVSS 4.0          | Technical severity vector               | Only as described in `../methodology/risk-assessment.md`. Never an invented score                                                                                             |
| CAPEC 3.9         | Attack pattern                          | Optional, when it clarifies the scenario, e.g. CAPEC-66 SQL Injection                                                                                                         |
| MITRE ATT&CK      | Adversary technique                     | Optional and uncommon for code findings, e.g. T1190 Exploit Public-Facing Application, T1195 Supply Chain Compromise                                                          |
| CVE / NVD         | Published vulnerabilities in components | Cite an ID only when read from an advisory source or tool output in this session. A first-party finding does not have a CVE                                                   |
| Vendor advisories | Framework or package issues             | Cite URL, affected range and conditions                                                                                                                                       |
| OSV               | Package advisories                      | Cite the OSV or GHSA ID with the matched locked version                                                                                                                       |

Common CWE choices: missing authorization CWE-862; incorrect authorization CWE-863; IDOR/BOLA CWE-639; SQL injection
CWE-89; OS command injection CWE-78; XSS CWE-79; path traversal CWE-22; SSRF CWE-918; unsafe deserialization CWE-502;
prototype pollution CWE-1321; CSRF CWE-352; mass assignment CWE-915; hardcoded credentials CWE-798; race condition
CWE-362; open redirect CWE-601; improper certificate validation CWE-295.
