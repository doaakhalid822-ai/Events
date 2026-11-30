"""Run only against a disposable database imported from event_system.sql.
Usage: python tests/integration.py http://127.0.0.1:8088
Uses the documented demo accounts and creates test bookings/events.
"""
import http.cookiejar
import json
import re
import sys
import urllib.error
import urllib.parse
import urllib.request

BASE = sys.argv[1].rstrip('/')
class Client:
    def __init__(self):
        self.jar = http.cookiejar.CookieJar()
        self.opener = urllib.request.build_opener(urllib.request.HTTPCookieProcessor(self.jar))
        self.token = self.get('session.php')[1]['csrf_token']

    def request(self, path, data=None, json_body=False):
        headers = {}
        if json_body:
            body = json.dumps(data).encode()
            headers = {'Content-Type': 'application/json', 'X-CSRF-Token': self.token}
        else:
            body = urllib.parse.urlencode(data).encode() if data is not None else None
        req = urllib.request.Request(BASE + '/' + path, body, headers)
        try:
            response = self.opener.open(req)
        except urllib.error.HTTPError as error:
            response = error
        content = response.read().decode()
        if 'application/json' in response.headers.get('Content-Type', ''):
            content = json.loads(content)
        assert 'Warning:' not in str(content) and 'Fatal error' not in str(content), content
        return response.status, content

    def get(self, path): return self.request(path)
    def post(self, path, data, csrf=True):
        return self.request(path, {**data, **({'csrf_token': self.token} if csrf else {})})
    def login(self, email, password, **extra):
        old = [(c.name,c.value) for c in self.jar]
        code, body = self.request('login-api.php', {'email':email,'password':password, **extra}, True)
        if code == 200:
            self.token = body['csrf_token']
            assert old != [(c.name,c.value) for c in self.jar], 'Session ID not rotated'
        return code, body

checks = 0
def check(condition, message):
    global checks
    assert condition, message
    checks += 1
    print('PASS:', message)

guest = Client()
code, page = guest.get('Admin.php?auth=1&role=admin&id=1')
check('loginForm' in page and 'Events Management' not in page, 'Forged URL cannot grant admin access')
for endpoint in ['add_event_api.php','update_event_api.php','delete_event_api.php']:
    check(guest.post(endpoint, {})[0] == 401, 'Anonymous API denied: ' + endpoint)
check(guest.get('get_booking.php?booking_id=1')[0] == 401, 'Anonymous booking lookup denied')
check(guest.login('admin@example.test', 'wrong')[0] == 401, 'Wrong password rejected')
check(guest.get('session.php')[1]['user'] is None, 'Failed login creates no authenticated session')

user = Client()
check(user.login('user@example.test','DemoUser!2026')[0] == 200, 'Hashed customer password accepted')
for endpoint in ['Admin.php','edit_event.php?id=1','add_event.php','update_event.php','delete_event.php','add_event_api.php','update_event_api.php','delete_event_api.php']:
    check(user.post(endpoint, {'id':1})[0] == 403, 'Customer cannot access admin operation: '+endpoint)
check(user.post('booking_process.php', {'event_id':1,'quantity':2}, csrf=False)[0] == 403, 'Missing CSRF token rejected')
check(user.post('booking_process.php', {'event_id':1,'quantity':-1})[0] == 422, 'Negative ticket quantity rejected')
check(user.post('booking_process.php', {'event_id':1,'quantity':5})[0] == 422, 'Oversized ticket quantity rejected')
code, page = user.post('booking_process.php', {'event_id':1,'quantity':2,'total_price':1,'user_id':1})
check(code == 200 and 'Booking Confirmed' in page, 'Booking completes and redirects to confirmation')
booking_id = re.search(r'Booking ID:</strong>\s*(\d+)',page)[1]
code, booking = user.get('get_booking.php?booking_id='+booking_id)
check(booking['booking']['total_price'] == 160 and booking['booking']['user_id'] == 2, 'Server ignores forged price and owner')
check('160' in user.get('PrintTicket.php?booking_id='+booking_id)[1], 'Owned ticket prints actual booking details')

admin = Client()
code, body = admin.login('admin@example.test','DemoAdmin!2026',return_url='https://example.org')
check(code == 200 and body['redirect'] == 'Admin.php', 'Admin login works and rejects external redirect')
check(admin.get('get_booking.php?booking_id='+booking_id)[0] == 200, 'Admin can view booking')
event = dict(title='Integration Test Event', city='Riyadh', price=0, image='assets/Logo.png', description='<script>alert(1)</script>',full_location='Demo venue',event_date='Demo date',event_time='Demo time')
check(admin.post('add_event_api.php',event)[0] == 200, 'Stored procedure creates free event')
events = admin.get('get_events.php')[1]
event_id = next(e['id'] for e in events if e['title'] == event['title'])
check(admin.post('update_event_api.php',{**event,'id':event_id,'price':25})[0] == 200, 'Stored procedure updates event')
check('&lt;script&gt;' in admin.get('edit_event.php?id='+str(event_id))[1], 'Edit fields escape HTML')
check(admin.post('update_event_api.php',{**event,'id':event_id,'price':-1})[0] == 422, 'Negative event price rejected')
check(admin.post('add_event_api.php',{**event,'image':'https://example.org/test.jpg'})[0] == 422, 'Invalid image path rejected')
check(admin.get('delete_event_api.php?id='+str(event_id))[0] == 405, 'GET cannot delete events')
check(admin.post('delete_event_api.php',{'id':event_id},csrf=False)[0] == 403, 'Delete requires CSRF')
check(admin.post('delete_event_api.php',{'id':event_id})[0] == 200, 'Stored procedure deletes unbooked event')
check(admin.post('delete_event_api.php',{'id':1})[0] == 409, 'Booked events cannot be deleted')
check('Booking Value (Demo)' in admin.get('Admin.php')[1], 'Admin dashboard renders database totals')
check(user.post('logout.php',{})[0] == 200, 'Logout completes')
check(user.get('session.php')[1]['user'] is None, 'Logout invalidates session')
check(user.get('get_booking.php?booking_id='+booking_id)[0] == 401, 'Logged-out session cannot read tickets')
print(f'{checks} integration checks passed.')
