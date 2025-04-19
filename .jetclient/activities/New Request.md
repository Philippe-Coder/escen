```toml
name = 'New Request'
method = 'GET'
url = 'http://localhost:8000/api/admin/activities/get-parentables'
sortWeight = 1000000
id = 'c820f5c4-1512-40a2-b7cd-9d0e867c4913'

[auth.bearer]
token = '67f8f3b08026fb4313099a52|u9L8WNm3kuvx5dFjnPWp1HL6fqY8t8qyHWJXp6yG4ba8b5be'

[body]
type = 'JSON'
raw = '''
{
  "name":"Voyage ",
  "theme":"À la recherche de Jésus ",
  "type":"Programme ordinaire",
  "day":5,
  "start_hour":"00:28",
  "end_hour":"06:00",
  "room":"4 ème salle ",
  "types":["in_person","online"]
}'''
```
