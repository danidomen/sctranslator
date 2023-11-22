/******/ (() => { // webpackBootstrap
/******/ 	var __webpack_modules__ = ({

/***/ "./resources/js/app.js":
/*!*****************************!*\
  !*** ./resources/js/app.js ***!
  \*****************************/
/***/ (() => {

//require('./bootstrap');

$(document).on('submit', '#create-account', '', function (e) {
  e.preventDefault();
  e.stopPropagation();
  $.post('/api/create-account', {
    name: $('#account-name').val(),
    copycat: $('#copycat_hash').val()
  }, 'json').done(function (result) {
    if (result.status == 'success') {
      console.log(result);
      $('#account_hash').html(result.message.translation_hash);
      $('#admin_token').html(result.message.admin_token);
      $('#account_url').attr('href', "/edit/en/".concat(result.message.translation_hash)).html(window.location.origin + '/edit/en/' + result.message.translation_hash);
      $('#account_admin_url').attr('href', "/edit/en/".concat(result.message.translation_hash, "/").concat(result.message.admin_token)).html(window.location.origin + '/edit/en/' + result.message.translation_hash + '/' + result.message.admin_token);
      $('#account_admin_url_btn').attr('href', "/edit/en/".concat(result.message.translation_hash, "/").concat(result.message.admin_token));
      bootstrap.Modal.getInstance('#createAccountModal').hide();
      bootstrap.Modal.getOrCreateInstance('#dataAccountModal').show();
    } else {
      $('#account_error').html(result.message).removeClass('d-none');
      console.error(result);
    }
  }).fail(function (result) {
    console.error(result);
  });
  return false;
});
$(document).on('focus', '.translate-input', function () {
  onExpandableTextareaInput({
    target: $(this)[0]
  });
  $(this).removeClass('greenFade error');
});
$(document).on('click', '.translation-bubble', function () {
  $(this).parent().find('textarea').val($(this).find('.text').text());
  $(this).parent().find('textarea').focus();
});
$(document).on('click', '#search-example', function () {
  $('#search').val($(this).text()).change();
  $('#search-form').submit();
});
window.getScrollHeight = function (elm) {
  var savedValue = elm.value;
  elm.value = '';
  elm._baseScrollHeight = elm.scrollHeight;
  elm.value = savedValue;
};
window.generatePagination = function (result) {
  if (result.message.links.length > 0) {
    $('.pagination').append("\n            <li class=\"d-flex align-items-center badge bg-info me-3\">\n                <div>\n                    Total Records ".concat(result.message.total, "\n                </div>\n            </li>\n        "));
    result.message.links.forEach(function (link) {
      var _link$url;
      var extractPageNumber = function extractPageNumber(text) {
        var match = text.match(/page=(\d+)/);
        return match ? parseInt(match[1], 10) : parseInt(text);
      };
      $('.pagination').append("\n                <li class=\"page-item " + (link.active ? 'active' : '') + "\">\n                    <a class=\"page-link\" href=\"#\" onclick=\"executeQuery(" + extractPageNumber((_link$url = link.url) !== null && _link$url !== void 0 ? _link$url : '' + result.message.current_page) + ")\">" + link.label + "</a>\n                </li>\n            ");
    });
  } else {
    $('.pagination').append("\n            <li class=\"page-item disabled\">\n                <a class=\"page-link\" href=\"#\">No results</a>\n            </li>\n        ");
  }
};
window.onExpandableTextareaInput = function (_ref) {
  var _ref2;
  var elm = _ref.target;
  // make sure the input event originated from a textarea and it's desired to be auto-expandable
  if (!elm.classList.contains('autoExpand') || !elm.nodeName == 'TEXTAREA') return;
  var minRows = elm.getAttribute('data-min-rows') | 0,
    rows;
  !elm._baseScrollHeight && getScrollHeight(elm);
  elm.rows = (_ref2 = minRows == 0) !== null && _ref2 !== void 0 ? _ref2 : 1;
  rows = Math.ceil((elm.scrollHeight - elm._baseScrollHeight) / 19);
  elm.rows = rows == 0 ? 1 : rows + 1;
};
window.copyToClipboard = function (element_id) {
  // Obtener el campo de texto
  var textToCopy = document.getElementById(element_id);

  // Copiar el texto seleccionado
  navigator.clipboard.writeText(textToCopy.value).then(function () {
    alert("Text copied to clipboard");
  })["catch"](function (err) {
    console.error('No se pudo copiar el texto: ', err);
  });
};
document.addEventListener('input', onExpandableTextareaInput);

/***/ }),

/***/ "./resources/css/app.css":
/*!*******************************!*\
  !*** ./resources/css/app.css ***!
  \*******************************/
/***/ ((__unused_webpack_module, __webpack_exports__, __webpack_require__) => {

"use strict";
__webpack_require__.r(__webpack_exports__);
// extracted by mini-css-extract-plugin


/***/ })

/******/ 	});
/************************************************************************/
/******/ 	// The module cache
/******/ 	var __webpack_module_cache__ = {};
/******/ 	
/******/ 	// The require function
/******/ 	function __webpack_require__(moduleId) {
/******/ 		// Check if module is in cache
/******/ 		var cachedModule = __webpack_module_cache__[moduleId];
/******/ 		if (cachedModule !== undefined) {
/******/ 			return cachedModule.exports;
/******/ 		}
/******/ 		// Create a new module (and put it into the cache)
/******/ 		var module = __webpack_module_cache__[moduleId] = {
/******/ 			// no module.id needed
/******/ 			// no module.loaded needed
/******/ 			exports: {}
/******/ 		};
/******/ 	
/******/ 		// Execute the module function
/******/ 		__webpack_modules__[moduleId](module, module.exports, __webpack_require__);
/******/ 	
/******/ 		// Return the exports of the module
/******/ 		return module.exports;
/******/ 	}
/******/ 	
/******/ 	// expose the modules object (__webpack_modules__)
/******/ 	__webpack_require__.m = __webpack_modules__;
/******/ 	
/************************************************************************/
/******/ 	/* webpack/runtime/chunk loaded */
/******/ 	(() => {
/******/ 		var deferred = [];
/******/ 		__webpack_require__.O = (result, chunkIds, fn, priority) => {
/******/ 			if(chunkIds) {
/******/ 				priority = priority || 0;
/******/ 				for(var i = deferred.length; i > 0 && deferred[i - 1][2] > priority; i--) deferred[i] = deferred[i - 1];
/******/ 				deferred[i] = [chunkIds, fn, priority];
/******/ 				return;
/******/ 			}
/******/ 			var notFulfilled = Infinity;
/******/ 			for (var i = 0; i < deferred.length; i++) {
/******/ 				var [chunkIds, fn, priority] = deferred[i];
/******/ 				var fulfilled = true;
/******/ 				for (var j = 0; j < chunkIds.length; j++) {
/******/ 					if ((priority & 1 === 0 || notFulfilled >= priority) && Object.keys(__webpack_require__.O).every((key) => (__webpack_require__.O[key](chunkIds[j])))) {
/******/ 						chunkIds.splice(j--, 1);
/******/ 					} else {
/******/ 						fulfilled = false;
/******/ 						if(priority < notFulfilled) notFulfilled = priority;
/******/ 					}
/******/ 				}
/******/ 				if(fulfilled) {
/******/ 					deferred.splice(i--, 1)
/******/ 					var r = fn();
/******/ 					if (r !== undefined) result = r;
/******/ 				}
/******/ 			}
/******/ 			return result;
/******/ 		};
/******/ 	})();
/******/ 	
/******/ 	/* webpack/runtime/hasOwnProperty shorthand */
/******/ 	(() => {
/******/ 		__webpack_require__.o = (obj, prop) => (Object.prototype.hasOwnProperty.call(obj, prop))
/******/ 	})();
/******/ 	
/******/ 	/* webpack/runtime/make namespace object */
/******/ 	(() => {
/******/ 		// define __esModule on exports
/******/ 		__webpack_require__.r = (exports) => {
/******/ 			if(typeof Symbol !== 'undefined' && Symbol.toStringTag) {
/******/ 				Object.defineProperty(exports, Symbol.toStringTag, { value: 'Module' });
/******/ 			}
/******/ 			Object.defineProperty(exports, '__esModule', { value: true });
/******/ 		};
/******/ 	})();
/******/ 	
/******/ 	/* webpack/runtime/jsonp chunk loading */
/******/ 	(() => {
/******/ 		// no baseURI
/******/ 		
/******/ 		// object to store loaded and loading chunks
/******/ 		// undefined = chunk not loaded, null = chunk preloaded/prefetched
/******/ 		// [resolve, reject, Promise] = chunk loading, 0 = chunk loaded
/******/ 		var installedChunks = {
/******/ 			"/js/app": 0,
/******/ 			"css/app": 0
/******/ 		};
/******/ 		
/******/ 		// no chunk on demand loading
/******/ 		
/******/ 		// no prefetching
/******/ 		
/******/ 		// no preloaded
/******/ 		
/******/ 		// no HMR
/******/ 		
/******/ 		// no HMR manifest
/******/ 		
/******/ 		__webpack_require__.O.j = (chunkId) => (installedChunks[chunkId] === 0);
/******/ 		
/******/ 		// install a JSONP callback for chunk loading
/******/ 		var webpackJsonpCallback = (parentChunkLoadingFunction, data) => {
/******/ 			var [chunkIds, moreModules, runtime] = data;
/******/ 			// add "moreModules" to the modules object,
/******/ 			// then flag all "chunkIds" as loaded and fire callback
/******/ 			var moduleId, chunkId, i = 0;
/******/ 			if(chunkIds.some((id) => (installedChunks[id] !== 0))) {
/******/ 				for(moduleId in moreModules) {
/******/ 					if(__webpack_require__.o(moreModules, moduleId)) {
/******/ 						__webpack_require__.m[moduleId] = moreModules[moduleId];
/******/ 					}
/******/ 				}
/******/ 				if(runtime) var result = runtime(__webpack_require__);
/******/ 			}
/******/ 			if(parentChunkLoadingFunction) parentChunkLoadingFunction(data);
/******/ 			for(;i < chunkIds.length; i++) {
/******/ 				chunkId = chunkIds[i];
/******/ 				if(__webpack_require__.o(installedChunks, chunkId) && installedChunks[chunkId]) {
/******/ 					installedChunks[chunkId][0]();
/******/ 				}
/******/ 				installedChunks[chunkId] = 0;
/******/ 			}
/******/ 			return __webpack_require__.O(result);
/******/ 		}
/******/ 		
/******/ 		var chunkLoadingGlobal = self["webpackChunk"] = self["webpackChunk"] || [];
/******/ 		chunkLoadingGlobal.forEach(webpackJsonpCallback.bind(null, 0));
/******/ 		chunkLoadingGlobal.push = webpackJsonpCallback.bind(null, chunkLoadingGlobal.push.bind(chunkLoadingGlobal));
/******/ 	})();
/******/ 	
/************************************************************************/
/******/ 	
/******/ 	// startup
/******/ 	// Load entry module and return exports
/******/ 	// This entry module depends on other loaded chunks and execution need to be delayed
/******/ 	__webpack_require__.O(undefined, ["css/app"], () => (__webpack_require__("./resources/js/app.js")))
/******/ 	var __webpack_exports__ = __webpack_require__.O(undefined, ["css/app"], () => (__webpack_require__("./resources/css/app.css")))
/******/ 	__webpack_exports__ = __webpack_require__.O(__webpack_exports__);
/******/ 	
/******/ })()
;