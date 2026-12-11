(function () {
	var root = document.querySelector('.product-variants');
	if (!root) {
		return;
	}
	var meta = document.querySelector('.product-variants__data');
	if (!meta) {
		return;
	}
	var source = [];
	try {
		source = JSON.parse(meta.textContent);
	} catch (error) {
		source = [];
	}
	if (!source.length) {
		return;
	}
	var print = document.createElement('p');
	print.className = 'product-variants__print';
	var list = document.createElement('ul');
	list.className = 'product-variants__list';
	var search = document.createElement('label');
	search.className = 'product-variants__search';
	search.textContent = 'All versions';
	var input = document.createElement('input');
	input.type = 'search';
	input.placeholder = 'Filter versions';
	search.appendChild(input);
	source.forEach(function (variant) {
		var item = document.createElement('li');
		var link = document.createElement('a');
		link.href = variant.url;
		if (variant.handle === root.dataset.current) {
			link.setAttribute('aria-current', 'page');
		}
		link.textContent = variant.title;
		item.appendChild(link);
		list.appendChild(item);
	});
	var render = function (filter) {
		var visible = 0;
		list.querySelectorAll('li').forEach(function (item) {
			var match = !filter || item.textContent.toLowerCase().indexOf(filter) >= 0;
			item.hidden = !match;
			if (match) {
				visible += 1;
			}
		});
		print.textContent = visible + ' of ' + source.length + ' versions shown.';
	};
	input.addEventListener('input', function () {
		render(input.value.toLowerCase());
	});
	root.appendChild(search);
	root.appendChild(print);
	root.appendChild(list);
	render('');
})();
