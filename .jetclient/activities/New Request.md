```toml
name = 'New Request'
method = 'PATCH'
url = 'https://09cf-2c0f-f0f8-701-8a00-303e-b38b-1ca6-a662.ngrok-free.app/api/trajets/670015b41469c/initiator-rate'
sortWeight = 1000000
id = 'c820f5c4-1512-40a2-b7cd-9d0e867c4913'

[auth.bearer]
token = '18|ArCSqbzkAfzw2lUacX1cwF9LP5qI5APufm89ySQDd69b8e66'

[body]
type = 'JSON'
raw = '''
{
  "evaluations": [
    {
      "user": "6244628W",
      "rate": 3,
      "comment": "Et ça, ça passe"
    } 
  ]
}'''
```
