<form action="{{ route('logout') }}" id="logout-form" method="post">
	@csrf
</form>

<script>
	function logout() {
		document.getElementById('logout-form').submit();
	}
</script>