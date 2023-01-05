//
//	IDfy
//	It assignes makes h1âŚh6 items as an URL encoded version of title
//
//	todo csekkolni az ID duplikĂĄtumokat. Ha van, akkor _# sorszĂĄmozott formĂĄtumban egĂŠszĂ­tse ki
//	todo ha nincs encode-olhatĂł szĂśveg a cĂ­mben, akkor #id_... formĂĄtumban
//	done skippelje a strong, em stb. tageket, ĂŠs csak a ânettĂłâ szĂśveget vegye alapul
//	todo legyen overwrite opciĂł, ha felĂźl szeretnĂŠnk Ă­rni a meglĂŠvĹket (nem javasolt)
//	todo kell neki egy hash lekĂśvetĹ pĂĄr is, ami a dinamikusan lĂŠtrehozott id-ra ugrik ha hozzĂĄrendelĂŠs utĂĄn talĂĄl az URL-ben
//
//	research:	http://stackoverflow.com/questions/286921/efficiently-replace-all-accented-characters-in-a-string
//				http://stackoverflow.com/questions/18123501/replacing-accented-characters-with-plain-ascii-ones


(function ( $ ) {

	$.fn.IDfy = function ( options ) {

		var defaultOptions = {
			selector: {
				default: "h1, h2, h3, h4, h5, h6"
			},
			overwrite: false		// true|false
		};

		var o = $.extend({}, defaultOptions, options),
			wrap = this[0] ? $(this) : $(o.selector.default);

		if (window.greenbox == undefined) {		// global namespace ellenĹrzĂŠse
			window.greenbox = {};				// creates global namespace if not exists
		}
		window.greenbox.idfy = [];				// idfy array is created

		return wrap.each(function(){
			var item = $(this),
				itemText = item.text(),
				encodedItemText = encodeURI(itemText),
				idCounter = 1;

			//if (overwrite)

			// ha az itemnek nincs mĂĄr ID-ja ĂŠs ugyanilyen ID-val mĂŠg nem szerepel tĂśbb
			if (item.attr("id") == undefined && $("#" + encodedItemText)) {
				item.attr("id", "encodedItemText");
			}
			//console.log(item, itemText);
		});
	};

} (jQuery));;/*
 Makes a select autocomplete

 Inputok:
 1. select tartalma
 2. generĂĄlt json ĂĄtadva Ăźres selectnek, eredmĂŠnyek visszaĂ­rva selectbe
 3. kintrĹl felszippantott json kattintĂĄsra, Ăźres selectnek, eredmĂŠnyek visszaĂ­rĂĄsa selectbe

 ------------
 LeĂ­rĂĄs

 ForrĂĄs:
 Az autocomplete egyelĹre csal selecttel mĹąkĂśdik. HĂĄrom forrĂĄsbĂłl szippantja fel:
 â˘ forrĂĄsbĂłl a select option-jeit felhasznĂĄlva,
 â˘ json formĂĄtumĂş vĂĄltozĂłbĂłl
 â˘ azonos szerverrĹl hĂ­vott json-bĂłl

 KĂŠt ĂĄllĂĄsa lehet:
 â˘ normĂĄl â sima select â, vagy
 â˘ multiple.
 UtĂłbbi esetĂŠn a kivĂĄlasztott elemek tagkĂŠnt jelennek meg.
 Ha a select inputja maga a forrĂĄs, akkor a select vĂĄltozĂĄsai tĂźkrĂśzĂŠse kerĂźlnek a virtuĂĄlis selectbĹl a selected property megjelĂślĂŠsĂŠvel.
 Ha a select tartalma Ăşgy kerĂźlt betĂśltĂŠsre vĂĄltozĂłbĂłl vagy jsonbĂłl, akkor egyrĂŠszt a benne lĂŠvĹ tartalom tĂśrlĂŠsre kerĂźl ĂŠs a selectbe csak
 a form postolĂĄsĂĄhoz szĂźksĂŠges option-Ăśk kerĂźlnek ĂĄtvezetĂŠse megjelĂślve Ĺket a selected propery-vel.

 ElvĂĄrt objektumnevek

 EsemĂŠnyek
 VĂĄltozĂĄsok esetĂŠn a forrĂĄs selecten elsĂźti a change() event-et.

 Research:
 http://www.cambiaresearch.com/articles/15/javascript-char-codes-key-codes

 todo kapcsolhatĂłvĂĄ tenni, hogy a nem lĂŠtezĹ elemeket ĂşjkĂŠnt adja hozzĂĄ a listĂĄhoz (tageknĂŠl kifejezetten kell)
 todo disabled attribĂştumot lekezelni!
 done copy style
 done copy class
 todo ha az elsĹ elem Ăźres, akkor a form is Ăźres, ha az elsĹ elemnek van ĂŠrtĂŠke, akkor legyen az az elsĹ > vagy ezt paramĂŠterezni
 todo sima selectre is mĹąkĂśdjĂśn, hogy mĂłdosĂ­toom az id-t, mert pl nem a value-ba teszem a cuccokar
 todo showFirstAsDefault kellene, hogy a legelsĹt is mint opciĂłt mutassa
 todo showFirstEmpty, amikor manuĂĄlisan betenne egy Ăźres elemet a tetejĂŠre
 todo tĂśrlĂŠs gombot normĂĄl select viselkedĂŠshez
 done a focus-szal egyszerre az ac-select is kapjon egy focus class-t
 done ha multiple ĂS sajĂĄt a forrĂĄs, akkor a selectbe valĂł visszaĂ­rĂĄst le kell kezelni!
 done betĂśltĂŠshez class rendelĂŠs, hogy lĂĄtvĂĄnyosabb lehessen az ĂĄllapot
 todo ha van value nĂŠlkĂźli elsĹ elem, azt ne is emelje ĂĄt!
 todo sima selectnĂŠl lehessen beĂĄllĂ­tani olyat is, hogy âegyik semâ, ami legelsĹkĂŠnt ĂŠpĂźl be!
 todo lekezelni az ĂŠrtĂŠkkel rendelkezĹ, de megjelenĂ­tĂŠs nĂŠlkli elemeket
 todo a keresĂŠs indĂ­tĂĄsĂĄt esemĂŠnykezelĹhĂśz kĂśtni, hogy a gĂŠpelĂŠst ne fogja meg
 todo tĂśmb sorbarendezĂŠs
 todo tĂśmb bontĂĄs abc szerinti rĂŠsztĂśmbĂśkre
 todo disabled ĂĄllapot lekezelĂŠse select alapjĂĄn
 todo hoverre ne a hovert ĂĄllĂ­tsa, hanem a rendes highlightot, amit billentyĹąĂźtĂŠsre csekkoljunk, jĂł helyen van-e
 done a select legenerĂĄlĂĄsĂĄt szĂŠtvĂĄlasztani a tartalommal valĂł feltĂśltĂŠstĹl > lehessen kezelni a betĂśltĂŠs esemĂŠnyt
 todo ha az alap select NEM multiple, akkor a generĂĄlt select sem lehet az, mert a visszaĂ­rĂĄs nem fog mĹąkĂśdni! ha az alap input, akkor ez nem gond
 done select visszaĂ­rĂĄskor triggelni rajta egy onChange-et
 todo ĂśsszekĂśtĂŠs tĂśbb mezĹn keresztĂźli szĹąrĂŠshez (egyik eredmĂŠnye alapjĂĄn mĂłdosul a kĂśvetkezĹ)
 todo mĂĄr betĂśltĂśtt ac_select tartalmĂĄnak frissĂ­tĂŠse|resetelĂŠse
 done tag tĂśrlĂŠse x-szel
 todo megadni mi legyen a target (input ĂŠs akkor hogy szerparĂĄlja az eredmĂŠnyeket) vagy select
 done szippantsa fel a selected elemeket a selectbĹl
 done kezdĹĂŠrtĂŠk megadĂĄs
 todo valĂłs idejĹą beleĂ­rĂĄs lehetĹsĂŠge
 todo csak szĂłkezdĹ egyezĂŠs|bĂĄrhol egyezĂŠs
 todo kĂŠsleltetĂŠs
 todo lista fel/lenyĂ­lĂĄs pozĂ­ciĂłtĂłl fĂźggĹen
 todo mobil megjelenĂŠs
 todo opt groupos/kĂŠtszintĹą feldolgozĂĄs > kĂŠtszintĹą json feldolgozĂĄs
 todo ĂĄtvenni a select szĂŠlessĂŠg beĂĄllĂ­tĂĄsait
 todo maximĂĄlis magassĂĄgot megadni listaelemszĂĄmban
 done a select feletti klikkelĂŠst â inputWrap
 todo alternatĂ­v outputot megadni ĂŠs abba milyen mĂłdon generĂĄlja a listĂĄt
 */

(function ( $ ) {

	$.fn.autoComplete = function ( options ) {

		var defaultOptions = {
			id:					"id",					// string|number â az option value ĂŠrtĂŠk alapĂŠrtelmezett elvĂĄrt objektumneve
			text:				"text",					// string|number â az option-ben megjelenĂ­tett szĂśveg alapĂŠrtelmezett elvĂĄrt objektumneve
			placeholderLoading:	"loading...",
			placeholder: 		"",						// input placeholder szĂśveg
			minimumCaracter:	0,						// minimum karakterszĂĄm, ami utĂĄn elkezd szĹąrni
			typeDelay: 			300,					// billentyĹąleĂźtĂŠs utĂĄni kĂŠsleltetĂŠs ms-ban
			typeRepeat: 		300,					// hĂĄny mp-enkĂŠnt ellenĹrizze a begĂŠpelt stringet a szĹąrĹ algoritmus
			multiple:			false,					// true|false â az alap select alapjĂĄn ĂĄllĂ­tja be
//			caseSensitive:		false,					// ture|false â egyezĂŠsnĂŠl szĂĄmĂ­tson-e a kis ĂŠs nagybetĹą
			preload:			true,					// true|false â ha true, akkor a dokival egyĂźtt tĂśltĹdik be, false esetĂŠn kattintĂĄsra
			firstLetterMatch:	false,					// true|false â szĂł eleji egyezĂŠs
			preSelected:		[],						// ha az inputban van egyezĂŠs, akkor ezeket megjelĂśli. Ha tĂśbb adat van ĂŠs a select nem multiple, akkor csak az elsĹt
			filterEmptyValues:	true,					// true|false â kiszedi az value nĂŠlkĂźli vagy Ăźres value-val rendelkezĹ elemeket elemeket
			copyClass:			true,					// true|false â ĂĄtveszi a selector class tartalmĂĄt
			copyStyle:			true,					// true|false â ĂĄtveszi a selector style tartalmĂĄt
			data: {
				src:			undefined,
				dataType:		"object"				// object|array
			},
			json: {
				src:			undefined,
//				type:			"json",					// json|jsonp
				dataType:		"object"				// object|array
			},
			selectors: {
				wrapID:					"ac-select-",
				wrapClass:				"ac-select",
				multiWrapClass:			"ac-select-multi-wrap",
				tagWrapClass:			"ac-select-tag-wrap",
				inputWrapClass:			"ac-select-input-wrap",
				multiTagClass: 			"ac-select-tag",
				multiTagTextClass: 		"ac-select-tag-text",
				multiTagRemoveClass: 	"ac-select-tag-remove",
				multiTagRemoveHTML: 	"Ă",
				inputClass:				"ac-select-input",
				inputFieldClass:		"ac-select-input-field",
				listClass:				"ac-select-list",
				hiddenSelectClass:		"ac-hidden-select",
				showClass:				"ac-show",
				multipleClass: 			"ac-select-multiple",
				multipleSelectedHide: 	"ac-multi-hide",		// ez az a hide, amikor multiple selectben a listĂĄbĂłl el akarom tĂźntetni
				listHighlight: 			"ac-select-hl",
				selectFocus: 			"ac-select--focus",
				loadingClass:			"ac-select-loading"
			}
		};

		var wrap = $(this),
			selectorType = this.selector.substr(0,1),	// selector tĂ­pusa, de szinte felesleges, mert csak id lehet
			selectID = this.selector.substr(1);			// selector neve; kĂŠsĹbb ez belekerĂźl az egyedi azonosĂ­tĂłkba

		return wrap.each(function() {

			var o = $.extend(true, {}, defaultOptions, options),
				selectItem = $(this),					// kivĂĄlasztott select
				selectWrap,								// lĂŠtrehozott virtuĂĄlis automplete-es select wrappere
				selectMultiWrap,
				selectTagWrap,
				selectInput,
				selectInputWrap,
				selectInputField,
				selectList,
				selectListItems,
				current,								// billentyĹąn valĂł lĂŠpdelĂŠs aktuĂĄlis pozĂ­ciĂłja a fileterdList-en belĂźl
				data = [],								// json formĂĄtumĂş tĂśmb
				dataList = [],							// html lista tĂśmbje
				selectedData = [],						// ebbe gyĹąlnek a kivĂĄlasztott ĂŠrtĂŠkpĂĄrok
				filteredList,							// a billentyĹązetrĹl valĂł lĂŠpdelĂŠshez kell egy aktuĂĄlis szĹąrt lista
				keyPressTimer,							// a billentyĹą leĂźtĂŠse utĂĄn mennyivel indĂ­tson keresĂŠst. Ha ennĂŠl gyorsabban gĂŠpelĂźnk, a timert lenullĂĄzza
				inputValPrevious,
				inputValCurrent,
				charCounter;							// filternĂŠl char counter


			// AlapbeĂĄllĂ­tĂĄsok -----------------------------------------------------------------------------------------

			// selector elrejtĂŠse, hogy ne legyen âpislogĂĄsâ
			selectItem.addClass(o.selectors.hiddenSelectClass);

			// multiselect beĂĄllĂ­tĂĄse az eredeti select alapjĂĄn
			o.multiple = selectItem.prop("multiple");

			// ha nem kĂźlsĹ forrĂĄsbĂłl tĂśli be a json-t, akkor nem jelenik meg a betĂśltĹ szĂśveg
			if (!o.json.src && !o.data.src) {
				o.placeholderLoading = o.placeholder;
			}

			// FeldolgozĂĄs ---------------------------------------------------------------------------------------------

			// kiĂźrĂ­ti a select tartalmĂĄt, akĂĄrmi is volt benne
			function emptySelect() {
				selectItem.empty();
			}


			// kezdĹ adatokkal valĂł feltĂśltĂŠs
			function setPreselected() {

				if (o.preSelected.length > 0) {

					// ha nem multiple, de tĂśbb elem van megadva, akkor csak a tĂśmb elsĹ eleme maradjon, a tĂśbbi tĂśrlĂŠsre kerĂźl
					if (!o.multiple) {
						o.preSelected.splice(1);
					}

					for (var i = 0; i < o.preSelected.length; i++) {
						selectListItems.filter("[data-value='" + o.preSelected[i] + "']").first().trigger("mousedown");		// mousemove amiatt, mert az elemeken is ezt az esemĂŠnyt kapja el
					}
				}
			}


			// kĂźlsĹ filebĂłl betĂślti a json tartalmĂĄt ĂŠs elindĂ­tja a feldolgozĂĄst
			function loadData() {

				initACSelect();							// lista legenerĂĄlĂĄsa html string alapjĂĄn

				$.getJSON(o.json.src, function (data) {
					dataToHTML(data);					// ĂĄtalakĂ­tĂĄs html stringgĂŠ (tĂśmb)
					generateList();
					setEvents();						// ĂĄltalĂĄnos esemĂŠnykezelĹk beĂĄllĂ­tĂĄse
					setSelectEvents();					// lista elmeinek esemĂŠnykezelĹje
					setPreselected();					// ha vannak indĂ­tĂłelemek kivĂĄlasztva, akkor azokat beteszi
				});
			}


			// json formĂĄtumĂş tĂśmbbĹl html listĂĄt generĂĄl
			function dataToHTML(dataArray) {

				if (dataArray.length > 0) {
					for (var i = 0; i < dataArray.length; i++) {
						dataList.push("<li data-value='" + dataArray[i][o.id] + "'>" + dataArray[i][o.text] + "</li>")
					}
				}
			}


			// a sima select tartalmĂĄbĂłl html listĂĄt generĂĄl
			function selectToHTML() {

				if (selectItem.find("option").length > 0) {
					selectItem.find("option").each(function() {
//							data.push({"id": this.value, "text": this.text })											// select alapjĂĄn kĂŠszĂ­t egy jsont
						dataList.push("<li data-value='" + this.value + "'>" + this.text + "</li>")						// select alapjĂĄn lekĂŠpez egy html listĂĄt
					});
				}
			}


			// legenerĂĄlja a html string (tĂśmb) alapjĂĄn a listĂĄt
			function initACSelect() {

				o.selectors.wrapID = selectorType + o.selectors.wrapID + selectID;										// egyedi ac_select-esĂ­tett id, amibe belefĹązi az eredeti id-t is

				// ac_select_multiple
				selectWrap = $("<div/>").attr("id", o.selectors.wrapID).addClass(function() {
					var classes = o.selectors.wrapClass;
					if (o.multiple == true) { classes += " " + o.selectors.multipleClass}								// ha multiple, akkor az ac_select kap egy plusz class-t is
					if (o.copyClass) {
						classes += " " + selectItem.attr("class").toString().replace(o.selectors.hiddenSelectClass, "");// ha engedĂŠlyezve van, akkor a select classait ĂĄtemeli a generĂĄlt selectre
					}
					return classes;
				}).attr("style", function() {
					if (o.copyStyle) {
						return selectItem.attr("style");
					}
				});

				// kijĂśn
//				selectMultiWrap = $("<div/>").addClass(o.selectors.multiWrapClass);

				selectWrap.addClass(o.selectors.loadingClass);															// loading class hozzĂĄrendelve
				selectInput = $("<div/>").addClass(o.selectors.inputClass);
				selectTagWrap = $("<ul/>").addClass(o.selectors.tagWrapClass);
				selectInputWrap = $("<div/>").addClass(o.selectors.inputWrapClass);
				selectInputField = $("<input/>").attr({"placeholder": o.placeholderLoading}).addClass(o.selectors.inputFieldClass);
				selectList = $("<ul/>").addClass(o.selectors.listClass);

				if (o.multiple) {
					selectItem.after( selectWrap.append( selectInput.append( selectTagWrap).append( selectInputWrap.append( selectInputField ) ) ).append( selectList ) );				// az Ăşj listaelemek beĂĄgyazĂĄsa
				} else {
					selectItem.after( selectWrap.append( selectInput.append( selectInputField ) ).append( selectList ) );				// az Ăşj listaelemek beĂĄgyazĂĄsa
				}
			}


			// a betĂśltĂśtt json vagy vĂĄltozĂł alapjĂĄn html lista generĂĄlĂĄsa
			function generateList() {
				selectList.html( dataList.join("") );
				selectListItems = selectList.children();
				selectWrap.removeClass(o.selectors.loadingClass);
				selectInputField.attr("placeholder", o.placeholder);
			}


			// esemĂŠnykezelĹk definiĂĄlĂĄsa
			function setEvents() {

				// billentyĹąlenyomĂĄsra vĂĄr

				$(window).on({
					keydown: function (e) {
						// esc â bezĂĄrja a listĂĄkat ĂŠs leveszi a fĂłkuszt az inputrĂłl
						if (e.keyCode == 27) {
							selectList.removeClass(o.selectors.showClass);
							selectInputField.blur();
							inputWatcherStop();
						}
					}
				});

				selectWrap.on("click", function() {
						selectInputField.focus();
					});

				selectList.on({
					mousemove: function(e) {
//						selectListItems.removeClass(o.selectors.listHighlight);	// hogy ne legyen egyszerre kĂŠt highlight
					}
				});

				selectInputField.on({
					click: function (e) {
						e.stopPropagation();
						selectList.addClass(o.selectors.showClass);
					},
					keydown: function (e) {

						if (!filteredList) {
							filteredList = selectListItems.not("." + o.selectors.listHighlight);
							current = 0;
						}

						// lista kinyitĂĄsa ha mĂŠg nem volna nyitva ha a billentyĹą nem: shift, backspace (8), tab (9), ctrl (17), alt (18), capslock (20), del (46), bal cmd/win (91), jobb cmd (93)
						if (!e.shiftKey && [8, 9, 17, 18, 20, 46, 91, 93].indexOf(e.keyCode) < 0) {
							selectList.addClass(o.selectors.showClass);
						}

						// backspace â tag-et tĂśrĂśl ha Ăźres az input ĂŠs van tag
						if (e.keyCode == 8 && selectInputField.val() == "" && selectTagWrap.children().length > 0) {
							removeTag( selectTagWrap.children().last() );
						}

						// tab esetĂŠn
						// todo ha mĂĄr volt kivĂĄlasztva ĂŠs Ăşgy ugrunk, akkor dupla kiemelĂŠs lesz, meg kell szĂźntetni
						if (e.keyCode == 9 || e.shiftKey && e.keyCode == 9) {

							// sima select esetĂŠn tabra kivĂĄlasztja az aktuĂĄlis ĂĄllapotot, multiple estĂŠn csak ugrik a kĂśvetkezĹre
							if (!o.multiple) {
								listItemSelected( filteredList.filter("." + o.selectors.listHighlight).first() );			// a highlighttal rendelkezĹt hozzĂĄadja
							}
							inputWatcherStop();
							return;
						}

						// enter â a listĂĄban legelsĹt hozzĂĄadja a tagekhez
						if (e.keyCode == 13) {
							e.preventDefault();
							listItemSelected( filteredList.filter("." + o.selectors.listHighlight).first() );			// a highlighttal rendelkezĹt hozzĂĄadja
							selectList.removeClass(o.selectors.showClass);												// lista bezĂĄsĂĄra
							return;
						}

						// page up
//								if (e.keyCode == 33) {}
						// page down
//								if (e.keyCode == 34) {}
						// left arrow
//								if (e.keyCode == 37) {}
						// right arrow
//								if (e.keyCode == 39) {}

						// arrow up
						if (e.keyCode == 38) {

							// ha tĂśbb mint egy szĹąrt elem van
							if (filteredList.length > 1) {

								current = filteredList.index( filteredList.filter("." + o.selectors.listHighlight) );

								if (current > 0) {
									filteredList.eq(current).removeClass(o.selectors.listHighlight).end().eq(current - 1).addClass(o.selectors.listHighlight);
								} else {
									filteredList.eq(current).removeClass(o.selectors.listHighlight).end().eq(filteredList.length - 1).addClass(o.selectors.listHighlight);
								}
							}
						}

						// arrow down
						if (e.keyCode == 40) {

							// ha tĂśbb mint egy szĹąrt elem van
							if (filteredList.length > 1) {

								current = filteredList.index( filteredList.filter("." + o.selectors.listHighlight) );

								if (current < filteredList.length - 1) {
									filteredList.eq(current).removeClass(o.selectors.listHighlight).end().eq(current + 1).addClass(o.selectors.listHighlight);
								} else {
									filteredList.eq(current).removeClass(o.selectors.listHighlight).end().eq(0).addClass(o.selectors.listHighlight);
								}
							}
						}

						clearTimeout(keyPressTimer);

						if ([33,38,40].indexOf(e.keyCode) < 0) {

							keyPressTimer = setTimeout(function () {
//								selectFilter(selectInputField.val());				// szĹąri a listĂĄt az input tartalma alapjĂĄn
//								inputWatcherStart();								// elindĂ­tja a billentyĹązetfigyelĂŠst (ĂŠs vĂĄltozĂĄs esetĂŠn szĹąr)
								clearTimeout(keyPressTimer);
							}, o.typeDelay);
						}

						return;
					},
					focus: function () {
						// megjelenĂ­ti a listĂĄkat
						selectWrap.addClass(o.selectors.selectFocus);
						selectList.addClass(o.selectors.showClass);
						inputWatcherStart();										// elindĂ­tja a billentyĹązetfigyelĂŠst (ĂŠs vĂĄltozĂĄs esetĂŠn szĹąr)
					},
					keyup: function (e) {

						/*clearTimeout(keyPressTimer);

						if ([33,38,40].indexOf(e.keyCode) < 0) {

							keyPressTimer = setTimeout(function () {
								selectFilter(selectInputField.val());				// szĹąri a listĂĄt az input tartalma alapjĂĄn

								// elindĂ­tja a tartalomfigyelĹt
								o.filterRepeatTimer = setInterval(function () {
									console.log("csekk", o.filterRepeatTimer);
								}, o.typeRepeat);

								clearTimeout(keyPressTimer);
							}, o.typeDelay);
						}*/
					},
					blur: function () {
						inputWatcherStop();
						var timer = setTimeout(function () {					// a kĂŠsleltetĂŠs a listĂĄban valĂł kattintĂĄs miatt szĂźksĂŠges!
							selectList.removeClass(o.selectors.showClass);
							selectWrap.removeClass(o.selectors.selectFocus);
						}, 10);
					}
				});
			}

			// elindĂ­tja a tartalomfigyelĹt â csak akkor ha mĂŠg nem futott â ĂŠs szĹąri a listĂĄt ha vĂĄltozĂĄs van
			function inputWatcherStart() {
//				console.log("start", o.filterRepeatTimer);
				if (!o.filterRepeatTimer) {
					o.filterRepeatTimer = setInterval(function () {
						inputValCurrent = selectInputField.val();
						// Ha vĂĄltozozz az input ĂŠrtĂŠke, akkor szĹąri a listĂĄt
						if (inputValCurrent !== inputValPrevious) {
							selectFilter(selectInputField.val());				// szĹąri a listĂĄt az input tartalma alapjĂĄn
						}
						inputValPrevious = inputValCurrent;
//						console.log("start & running", o.filterRepeatTimer);
					}, o.typeRepeat);
				}
			}

			// leĂĄllĂ­tja a leĂźtĂŠsfigyelĹt â csak akkor ha volt egyĂĄltalĂĄn
			function inputWatcherStop() {
				if (o.filterRepeatTimer) {
					clearInterval(o.filterRepeatTimer);
					o.filterRepeatTimer = undefined;							// biztos ami biztos
//					console.log("input watcher stop", o.filterRepeatTimer);
				}
			}

			// esemĂŠnyek egy dinamikusan generĂĄlt listaelemen
			function setSelectEvents() {
				selectListItems.on({
					mousedown: function(e) {
						e.preventDefault();
						e.stopPropagation();
						listItemSelected( $(this) );
						selectWrap.removeClass(o.selectors.selectFocus);		// leveszi a fĂłkuszt jelzĹ class-t
						selectList.removeClass(o.selectors.showClass);			// lista elrejtĂŠse
					},
					mouseover: function (e) {
//						e.preventDefault();
						e.stopPropagation();
						$(this).addClass(o.selectors.listHighlight);
					},
					mouseout: function () {
						$(this).removeClass(o.selectors.listHighlight);			// eltĂźnteti az esetlegsen megjelenĹ highlightot
					}
				});
			}


			// listaelem kivĂĄlasztĂĄsa
			function listItemSelected(item) {

				inputWatcherStop();

				// ha van egyĂĄltalĂĄn megjelenĂ­thetĹ elem
				if (item.length > 0) {

					// ha multiple a select
					if (o.multiple) {
						addTag(item);																// tag hozzĂĄadĂĄsa

					// ha csak egy elemet lehet kivĂĄlasztani
					} else {
						selectedData = [];															// selected reset
						selectedData.push({"id": item.attr("data-value"), "text": item.text()});	// az Ăşj elem pusholĂĄsa
						selectInputField.val(item.text());											// inputba visszaĂ­rni
						selectList.removeClass(o.selectors.showClass);								// panel elrejtve

						// attĂłl fĂźggĹen hogy betĂśltĂśtt vagy forrĂĄsban lĂŠvĹ selectrĹl van szĂł csak megjelĂśl ĂŠs change elsĂźt vagy lĂŠtrehoz/tĂśrĂśl/change elsĂźt
						if (!o.json.src && !o.data.src) {
							selectItem.children().prop('selected', false).end().find("[value='" + item.attr("data-value") + "']").prop('selected', true).end().change();	// select jelĂślĂŠs mindenrĹl tĂśrĂśl, kivĂĄlasztott megjelĂślĂŠs select-kĂŠnt, select change elsĂźt
						} else {
//							emptySelect();															// select ĂźrĂ­tĂŠse
							var option = $("<option/>").attr("value", item.attr("data-value")).text(item.text()).prop('selected', true);	// selectedre ĂĄllĂ­tott option lĂŠtrehozĂĄsa
							selectItem.append( option ).change();									// option beĂĄllĂ­tĂĄsa, change elsĂźtĂŠse
						}
					}
				}
			}


			// tag hozzĂĄadĂĄsa a taglistĂĄhoz
			function addTag(item) {

				// ha nem az elsĹ Ăźres elemen ĂĄllunk
				if (item.is("[data-value]") && item.attr("data-value") !== "") {

					// tag lĂŠtrehozĂĄsa az item property-k alapjĂĄn tĂśrlĹ gombbal ĂŠs esemĂŠnykezelĹvel
					var tag = $("<li/>").addClass(o.selectors.multiTagClass).attr("data-value", item.attr("data-value"))
						.append( $("<div/>").addClass(o.selectors.multiTagRemoveClass).html(o.selectors.multiTagRemoveHTML).on("click", function(e) {
							e.preventDefault();
							removeTag( $(this).closest("." + o.selectors.multiTagClass) );
						}))
						.append( $("<div/>").addClass(o.selectors.multiTagTextClass).text(item.text()) );

					selectedData.push({"id": item.attr("data-value"), "text": item.text()});	// selected pusholva
					selectTagWrap.append( tag );												// tab beszĂşrĂĄsa
					selectInputField.val("");														// input tartalmĂĄnak tĂśrlĂŠse, miutĂĄn a tag âfelhasznĂĄlĂłdottâ
					item.addClass(o.selectors.multipleSelectedHide);							// kivĂĄlasztott elem elrejtĂŠse a listĂĄbĂłl

					// ha a forrĂĄs a kĂłdban van, azaz nem betĂśltĂśtt option-Ăśk alapjĂĄn, akkor selected-re ĂĄllĂ­tja a megfelelĹ option-t
					if (!o.json.src && !o.data.src) {
						selectItem.find("[value='" + item.attr("data-value") + "']").prop('selected', true).end().change();

						// ha a forrĂĄs betĂśltĂśtt jsonbĂłl vagy vĂĄltozĂłbĂłl, akkor a selectbe bemozgatja a selectedre ĂĄllĂ­tott option-t
					} else {
						var option = $("<option/>").attr("value", item.attr("data-value")).text(item.text()).prop('selected', true);	// selectedre ĂĄllĂ­tott option lĂŠtrehozĂĄsa
						selectItem.append( option ).change();									// option beĂĄllĂ­tĂĄsa, change elsĂźtĂŠse
					}
				}
			}


			// tĂśrli az ĂĄtadott tag-et ĂŠs visszaĂĄllĂ­tja a listaelemet;
			function removeTag(item) {
				selectedData.splice(searchObjectInArray(selectedData, item.attr("data-value")), 1);	// kiveszi a selectData tĂśmbbĹl a tĂśrĂślt elemet
				item.remove();																		// tĂśrli a megjelenĂ­tett tag-et
				selectListItems.filter("[data-value='" + item.attr("data-value") + "']").removeClass(o.selectors.multipleSelectedHide);	// a listĂĄban visszaĂĄllĂ­tja a tĂśrĂślt tag listaelemĂŠt

				if (!o.json.src && !o.data.src) {
					selectItem.find("[value='" + item.attr("data-value") + "']").prop('selected', false).end().change();;				// tĂśrli a kijelĂślĂŠst a normĂĄl selectbĹl
				} else {
					selectItem.find("[value='" + item.attr("data-value") + "']").remove().end().change();				// tĂśrli az elemet a selectbĹl ĂŠs elsĂźti a change-et
				}
			}

			// visszaadja, hogy adott json tĂśmb hanyadik elemĂŠnek ID-jĂŠvel egyezik a keresett string
			function searchObjectInArray(arrayItem, searchString) {
				var result = -1;
				for (var i = 0; i < arrayItem.length; i++) {
					if (arrayItem[i].id == searchString) {
						return i;
					}
				}
				return result;
			}


			// a billentyĹąleĂźtĂŠseknek megfelelĹen leszĹąri a listĂĄt beĂĄllĂ­tva a lĂĄthatĂłsĂĄgot
			function selectFilter(filter) {

				// ha a beĂ­rt karakterszĂĄm elĂŠrte a paramĂŠterkĂŠnt megadott minimumot
				if (filter.length >= o.minimumCaracter) {

					selectListItems.each(function () {

						var listItem = $(this);

						// ha nincs egyezĂŠs
						if (listItem.text().toUpperCase().indexOf(filter.toUpperCase()) < 0) {
							listItem.hide();

							// ha van egyezĂŠs, akkor megjelenĂ­ti
						} else {
							listItem.show();
						}
					});

					// megjelĂśli az elsĹ nem rejtett, nem hide-olt elemet ha mĂŠg nincs
					selectListItems.removeClass(o.selectors.listHighlight).not(":hidden").not("." + o.selectors.multipleSelectedHide).first().addClass(o.selectors.listHighlight);

					// ha a karakterszĂĄm alatta van, akkor mindet megjelĂśli ĂŠs leveszi a highlightot, kĂźlĂśnben visszatĂśrlĂŠsnĂŠl az elsĹ megmaradna kijelĂśltnek
				} else {
					selectListItems.show().removeClass(o.selectors.listHighlight);
				}

				// a billentyĹązeten valĂł lĂŠpdelĂŠshez a leszĹąrt aktuĂĄlis lista ĂŠrtĂŠkadĂĄsa
				filteredList = selectListItems.not(":hidden").not("." + o.selectors.multipleSelectedHide);
			}


			// autocomplete inicializĂĄlĂĄsa
			function init() {

				// ha kĂźldĹ json a forrĂĄs
				if (o.json.src) {

					// ha a json elĹtĂśltĂśtt, azaz nem kattintĂĄsra tĂślti be az adott json-t
					if (o.preload) {
						emptySelect();			// kipucolja a select tartalmĂĄt
						loadData();				// indĂ­tja a betĂśltĂŠst ĂŠs feldolgozĂĄst

					// ha a json-t az inputba tĂśrtĂŠnĹ elsĹ kattintĂĄskor tĂśltjĂźk be
					} else {
						emptySelect();
						initACSelect();
						generateList();
						setEvents();
						setSelectEvents();
						setPreselected();
					}

				// ha json formĂĄtumĂş sima tĂśmb a forrĂĄs
				} else if (o.data.src) {
					emptySelect();				// kipucolja a select tartalmĂĄt
					dataToHTML(o.data.src);		// json formĂĄtumbĂłl html âstringetâ generĂĄl
					initACSelect();				// legenerĂĄlja a select ĂĄltalĂĄnos elemeit
					generateList();				// legenerĂĄlja a html listĂĄt a html âstringâ alapjĂĄn
					setEvents();				// ĂĄltalĂĄnos esemĂŠnykezelĹk beĂĄllĂ­tĂĄs
					setSelectEvents();			// legenerĂĄlt lista esemĂŠnykezelĹinek beĂĄllĂ­tĂĄsa
					setPreselected();			// ha vannak indĂ­tĂłelemek kivĂĄlasztva, akkor azokat beteszi

				// ha a select tartalma maga a forrĂĄs
				} else {
					selectToHTML();
					initACSelect();
					generateList();
					setEvents();
					setSelectEvents();
					setPreselected();
				}
				return;
			}

			init();
		});
	};

} (jQuery));
;//if (typeof console == 'undefined') {
//	var console = {};
//	console.log = function() {return;};
//	console.debug = function() {return;};
//	console.info = function() {return;};
//	console.warn = function() {return;};
//	console.exception = function() {return;};
//};
;/*
 Makes an input datePicker

 ĂltalĂĄnos leĂ­rĂĄs
  Van egy keret, illetve azon belĂźl egy âbodyâ, amibe belegenerĂĄlĂłdik a funkcionalitĂĄs. Minden mĂĄs szabadon variĂĄlhatĂł a defaultkĂŠnt ĂĄtadott forrĂĄsan.
  Fontos, hogy az abban szereplĹ classok alapjĂĄn azonosĂ­tja a funkciĂłgombokat ĂŠs funkciĂłhelyeket.
  Azaz ha pl. egy elĹzĹ hĂłnapra mutatĂł gombot tĂśrlĂźnk, akkor az nem jelenik meg.

 Ami azonosĂ­tĂĄsra kerĂźl:
 â˘ keret
 â˘ dp-modal-body ami a tartalom kontĂŠner
 â˘ minden elem kĂźlĂśn kĂźlĂśn a kerethez kĂŠpes kerĂźl megkeresĂŠsre

 todo chrome-os megoldĂĄst kĂśrĂźljĂĄrni, hogy csak abban lehet-e tiltani
 todo onfocusra automatikusan felnyĂ­ljon vagy csak kattintĂĄsra
 todo destroy kapcsolĂłt bevezetni, ha valami miatt megszĂźntetnĂŠm akĂĄr menet kĂśzben a mĹąkĂśdĂŠst
 todo placeholder automatikusan mutassa a nyelvfĂźggĹ dĂĄtumformĂĄtumot
 todo menet kĂśzbeni frissĂ­tĂŠs | vagy rĂĄkattintĂĄsra inicializĂĄlĂĄs!
 todo megoldani a kezdĹĂŠtĂŠk megadĂĄst ha nem mai nappal indul
 todo ĂŠv ĂŠs hĂłnap sorrend
 todo ha van id-ja, akkor esetleg a .dp-modal-ja is kaphatna kiegĂŠszĂ­tett nevĹąt kĂźlĂśn azonosĂ­tĂĄs miatt
 todo kĂŠsĹbbiekben autotomplete-hez hasonlĂł idvĂĄlasztĂł bekĂśtĂŠse
 todo touch eszkĂśzĂśn csekkolni hogy legyen
 todo ha manual ĂS modal is engedĂŠlyezett, akkor
 todo angol na, hĂłnap neveknĂŠl a kis- ĂŠs nagybetĹąket egy szintre hozni, ne ezen mĂşljon
 done modalt ne csak ablakba tegye, hanem lehessen neki targetet is megadni!
 todo mai napra ugrĂĄs
 todo a generĂĄlt napokhoz data-day ĂŠs data-dayshort property-kĂŠnt belegenerĂĄlni a nap nevĂŠt
 todo februĂĄrt lekezelni!!!
 todo year selector esetĂŠn tĂłl-if ĂŠrtĂŠket megadni: csak tĂłl, csak ig, range pl: ["today", "..."], ["...", "today"]

 Research
 Chrome natĂ­v dĂĄtumvĂĄlasztĂł letiltva:
 http://stackoverflow.com/questions/11320615/disable-native-datepicker-in-google-chrome

 */

(function ( $ ) {

	$.fn.datePicker = function ( options ) {

		var defaultOptions = {
			firstDayOfWeek:		"monday",				// monday|sunday
			dateFormat:			undefined,				// dĂĄtum formĂĄtum
			outputFormat:		undefined,				// default js
			dayNames:			undefined,				// [] â felsorolĂĄs
			dayShortNames:		undefined,				// [] â felsorolĂĄs
			monthNames:			undefined,				// [] â felsorolĂĄs
			monthShortNames:	undefined,				// [] â felsorolĂĄs
			dayPeriodName:		undefined,				// [] â felsorolĂĄs
			hourType:			undefined,				// 12|24
			dateTimeDivider:	undefined,				// dĂĄtum ĂŠs Ăłra elvĂĄlasztĂł
			timeFormat:			undefined,				// Ăłra formĂĄtum â "hh:mm"
			showDayPeriod:		undefined,				// true|false â show am/pm
			launchDate:			undefined,				// Date() tĂ­pusĂş kezdĹĂŠrtĂŠk, ami felĂźlĂ­rja a mai napot
			modalPosition:		"auto",					// auto|modal|none â ha nincs target â auto: maga szĂĄmolja; modal: normal modalkĂŠnt viselkedik; none: csak css formĂĄzĂĄssal jelenik meg
			dayBreak:			7,						// hĂĄny elem kerĂźlhet egy sorba
			hiddenWeekDays:		[],						// rejtett napok listĂĄja angolul ["saturday", "sunday"] vagy (0â6) [5, 6]
			modal:				true,					// true|false â engedĂŠlyezie-e modal felnyitĂĄsĂĄt
			manual:				false,					// true|false â engedĂŠlyezi-e manuĂĄlis dĂĄtum beĂ­rĂĄsĂĄt
			preview:			false,					// true|false â ha engedĂŠlyezve van a manual, akkor mutasson-e segĂŠs dĂĄtumpanelt gĂŠpelĂŠskor
			yearSelector:		false,					// true|false â ĂŠvvĂĄlasztĂł selectkĂŠnt
			monthSelector:		false,					// true|false â hĂłvĂĄlasztĂł selectkĂŠnt
			timeSelector:		false,					// true|false â szĂźksĂŠg van-e idĹ beĂĄlĂ­tĂĄsra? (Ăłra:perc)
			language:			false,					// false|hu|en â nyelvet alapbĂłl a legkĂśzelebbi lang=""-bĂłl szedi hierarchiĂĄban felette. Ha nem talĂĄl megfelelĹt, akkor "en" lesz
			relativeDayNames:	false,					// true|false â tegnap, ma, holnap
			weekBreak:			true,					// true|false - a rejtett napokat is figyelembevĂŠve hĂŠt vĂŠgĂŠn (vagy pĂŠnteken ha a hĂŠtvĂŠge rejtett) tĂśri a hetet
			disabled:			["22", "Monday", ["dĂĄtimtĂłl", "dĂĄtumig"], "pontos dĂĄtum"],	// kivĂŠtelek megadĂĄsa, amiket ne lehessen vĂĄlasztani
			target:				false,					// false esetĂŠn ablak, ellenkezĹ esetben selectort vĂĄr ahova a modalt generĂĄlhatja ĂS a target kap egy open classt is
			monthDays:			[31, 28, 31, 30, 31, 30, 31, 30, 31, 30, 31, 30],
			events:				[
				{
					class:		"dp-day-weekend",
					dates:		[{dayday:"saturday"}, {dayday:"sunday"}] 	// dĂĄtum formĂĄtum ha csak hĂłnapod adunk meg, akkor minden hĂłnap, ha napot, akkor minden nap stb. {year:2014, month:8, day:20} vagy {dayday:"monday"}
				},
				{
					class:		"dp-holiday",
					dates:		[{month:8, day:20}]		// dĂĄtum formĂĄtum ha csak hĂłnapod adunk meg, akkor minden hĂłnap, ha napot, akkor minden nap stb.
				}
			],

			selector: {
				default:				"input[type='date']",
//				modalClass:				".dp-modal",
				modalBody:				".dp-modal-body",		// modal body
				prev:					".dp-prev",				// prev month
				next:					".dp-next",				// next month
				monthClass:				"dp-month",
				weekDayClass:			"dp-weekday",			// napok nevei a fejlĂŠcben
				dayListClass:			"dp-day-list",			// a hĂŠt napjai listĂĄban
				dayClass:				"dp-day",				// napok jelĂślĹse
				selectedClass:			"dp-day-selected",		// selected day
				yearSelectorClass:		"dp-year-selector",
				monthSelectorClass:		"dp-month-selector",
				timeSelectorClass:		"dp-time-selector",
				timeSelectorFieldClass:	"dp-time-selector-field",
				modalOpenClass:			"dp-modal-open",
				targetOpenClass:		"dp-target-open",
				dayWeekendClass:		"dp-day-weekend",
				dayEmptyClass:			"dp-day-empty"
			},

			attr: {
				modal: {
					name:				"data-modal-type",
					value:				"datepicker"
				}
			},

			html: {
				default:				"<div class='dp-modal'><div class='dp-modal-dialog'><div class='dp-modal-content'><div class='dp-modal-header'><div class='dp-navigation'><a class='dp-prev' href='#'>â</a><a class='dp-next' href='#'>â</a><div class='dp-selectors'><div class='dp-year-selector'></div><div class='dp-month-selector'></div></div></div></div><div class='dp-modal-body'><div class='dp-month'></div><div class='dp-time-selector'><label></label><input class='dp-time-selector-field' type='time'/></div></div></div></div></div>",
				defaultOld:				"<div class='dp-modal'><div class='dp-modal-dialog'><div class='dp-modal-content'><div class='dp-modal-body'></div></div></div></div>"
			},

			css: {},

			languageVersion: {
				hu: {
					dayNames:			["hĂŠtfĹ", "kedd", "szerda", "csĂźtĂśrtĂśk", "pĂŠntek", "szombat", "vasĂĄrnap"],
					dayShortNames:		["h", "k", "sz", "cs", "p", "sz", "v"],
					monthNames:			["januĂĄr", "februĂĄr", "mĂĄrcius", "ĂĄprilis", "mĂĄjus", "jĂşnius", "jĂşlius", "augusztus", "szeptember", "oktĂłber", "november", "december"],
					monthShortNames:	["jan", "feb", "mĂĄr", "ĂĄpr", "mĂĄj", "jĂşn", "jĂşl", "aug", "szep", "okt", "nov", "dec"],
					dayPeriodName:		["de", "du"],
					firstDayOfWeek:		"monday",		// "monday"|"sunday"
					dateFormat:			"yyyy-mm-dd",	// dĂĄtum formĂĄtum
					timeFormat:			"hh:mm",		// Ăłra formĂĄtum
					dateTimeDivider:	" ",			// dĂĄtum ĂŠs Ăłra elvĂĄlasztĂł
					hourType:			24,				// 12|24
					showDayPeriod:		false			// true|false â show am/pm
				},
				en: {
					dayNames:			["Monday", "Tuesday", "Wednesday", "Thursday", "Friday", "Saturday", "Sunday"],
					dayShortNames:		["Mon", "Tue", "Wed", "Thu", "Fri", "Sat", "Sun"],
					monthNames:			["January", "February", "March", "April", "May", "June", "July", "August", "September", "October", "November", "December"],
					monthShortNames:	["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"],
					dayPeriodName:		["am", "pm"],
					firstDayOfWeek:		"monday",		// "monday"|"sunday"
					dateFormat:			"dd/mm/yyyy",	// dĂĄtum formĂĄtum
					timeFormat:			"hh:mm",		// Ăłra formĂĄtum
					dateTimeDivider:	" ",			// dĂĄtum ĂŠs Ăłra elvĂĄlasztĂł
					hourType:			12,				// 12|24
					showDayPeriod:		true			// true|false â show am/pm
				},
				"en-gb": {
					dayNames:			["Monday", "Tuesday", "Wednesday", "Thursday", "Friday", "Saturday", "Sunday"],
					dayShortNames:		["Mon", "Tue", "Wed", "Thu", "Fri", "Sat", "Sun"],
					monthNames:			["January", "February", "March", "April", "May", "June", "July", "August", "September", "October", "November", "December"],
					monthShortNames:	["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"],
					dayPeriodName:		["am", "pm"],
					firstDayOfWeek:		"monday",		// "monday"|"sunday"
					dateFormat:			"dd/mm/yyyy",	// dĂĄtum formĂĄtum
					timeFormat:			"hh:mm",		// Ăłra formĂĄtum
					dateTimeDivider:	" ",			// dĂĄtum ĂŠs Ăłra elvĂĄlasztĂł
					hourType:			12,				// 12|24
					showDayPeriod:		true			// true|false â show am/pm
				},
				"en-us": {
					dayNames:			["Monday", "Tuesday", "Wednesday", "Thursday", "Friday", "Saturday", "Sunday"],
					dayShortNames:		["Mon", "Tue", "Wed", "Thu", "Fri", "Sat", "Sun"],
					monthNames:			["January", "February", "March", "April", "May", "June", "July", "August", "September", "October", "November", "December"],
					monthShortNames:	["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"],
					dayPeriodName:		["am", "pm"],
					firstDayOfWeek:		"sunday",		// "monday"|"sunday"
					dateFormat:			"mm/dd/yyyy",	// dĂĄtum formĂĄtum
					timeFormat:			"hh:mm",		// Ăłra formĂĄtum
					dateTimeDivider:	" ",			// dĂĄtum ĂŠs Ăłra elvĂĄlasztĂł
					hourType:			12,				// 12|24
					showDayPeriod:		true			// true|false â show am/pm
				}
			}
		};



		var o = $.extend(true, {}, defaultOptions, options),
			wrap = $(this).length > 0 ? $(this) : $(o.selector.default),
			calendar;									// alapnaptĂĄr


		return wrap.each(function() {

			var datePicker = $(this).prop('type','text'),	// forrĂĄs input
				datePickerModal,							// Ăşj modal kontĂŠner
				modalBody,									// dinamikus modal body
				modalMonth,									// dinamikus hĂłnap
				modalMonthDay,								// dinamikus hĂłnap napjai [1...31]
				modalWeekday,								// hĂŠt napjainak kontĂŠnere
				modalWeekdayDay,							// hĂŠt napjainak neve
				modalDayList,								// a nap listĂĄjĂĄnak kontĂŠnere
				modalYearSelector,							// ĂŠvvĂĄlasztĂł
				modalMonthSelector,							// hĂłnapvĂĄlasztĂł
				modalTimeSelectorField,						// ĂłravĂĄlasztĂł
				modalTarget,								// ha volt megadva mĂĄs selector
				today = dateToObject(new Date()),			// mai nap
				isOver = false,								// modal fĂślĂśtt ĂĄllunk-e
				current,									// aktuĂĄlis dĂĄtum Objektum (nem Date!, hanem sajĂĄt)
				lang;										// nyelv specifikus beĂĄllĂ­tĂĄsok

			// megprĂłbĂĄlja beĂĄllĂ­tani a datepicker nyelvĂŠt a kĂśvetkezĹ sorrend szerint: paramĂŠter > html lang paramĂŠtere > ha egyik sem, akkor "en"
			lang = o.languageVersion[o.language] || o.languageVersion[datePicker.closest("[lang]").attr("lang")] || o.languageVersion["en"];

//			Date tartalomtĂ­pust szĂŠtbontott objektumkĂŠnt adja vissza
			function dateToObject(date) {
				return {
					year:	date.getFullYear(),
					month:	date.getMonth(),
					day:	date.getDate(),
					dayday:	date.getDay(),
					hour:	date.getHours(),
					minute:	date.getMinutes()
				}
			}

//			dĂĄtum objektumot Date formĂĄtumĂşvĂĄ alakĂ­tja figyelembevĂŠve az indulĂłĂŠrtĂŠkeket
			function objectToDate(dateObj) {
				return new Date([dateObj.year, dateObj.month + 1, dateObj.day + 1].join("/"));
			}

//			paramĂŠterek alapjĂĄn legenerĂĄlja a modalt ĂŠs azonosĂ­tja a funciĂłelemeket
			function setModal() {

				datePickerModal = $(o.html.default);			// html struktĂşra DOM objektummĂĄ alakĂ­tva
				modalTarget = $(o.target);
				modalBody = datePickerModal.find(o.selector.modalBody);
				modalYearSelector = datePickerModal.find("." + o.selector.yearSelectorClass);
				modalMonthSelector = datePickerModal.find("." + o.selector.monthSelectorClass);
				modalTimeSelectorField = datePickerModal.find("." + o.selector.timeSelectorFieldClass);

				// tĂśbbszĂśrĂśs fĂźggvĂŠnyhĂ­vĂĄs esetĂŠn, elkerĂźlendĹ a duplikĂĄtumokat, tĂśrli az elĹzmĂŠnyeket ha vannak
				datePicker.next("[" + o.attr.modal.name + "='" + o.attr.modal.value + "']").remove();

				// ha van target, akkor oda teszi a modalt ĂŠs ellenĹrzi, hogy egy mĂĄsik pluginhĂ­vĂĄs mĂĄr nem tett-e utĂĄna egy modal. Ha igen, tĂśrli
				if (o.target) {
					modalTarget.children().first("[" + o.attr.modal.name + "='" + o.attr.modal.value + "']").remove();	// tĂśbbszĂśrĂśs fĂźggvĂŠnyhĂ­vĂĄs esetĂŠn, elkerĂźlendĹ a duplikĂĄtumokat, tĂśrli az elĹzmĂŠnyeket ha vannak
					modalTarget.prepend( datePickerModal.attr(o.attr.modal.name, o.attr.modal.value) );					// ha van target, akkor annak az elejĂŠre kerĂźl â az attr a lehetsĂŠges kĂŠsĹbbi duplikĂĄtumok szĹąrĂŠse miatt kell
				} else {
					datePicker.after( datePickerModal.attr(o.attr.modal.name, o.attr.modal.value) );					// ha nincs target, akkor kĂśzvetlenĂźl az input utĂĄn
				}

				if (!o.timeSelector) {
					datePickerModal.find("." + o.selector.timeSelectorClass).remove();
				}

				setModalPosition();
			}

//			BeĂĄllĂ­tja a modal pozĂ­ciĂłjĂĄt a megadott paramĂŠtereknek megfelelĹen
			function setModalPosition() {

				if (o.target) { return }						// ha van target, akkor nem csinĂĄl semmit

				// todo ha auto, akkor kap egy auto-s class-t ĂŠs kiszĂĄmolgatja a pozĂ­ciĂłjĂĄt ha akĂ­v az ablak
				if (o.modalPosition == "auto") {


				// todo ha modal, akkor kap egy modal-os class-t
				} else if (o.modalPosition == "modal") {

				// ha none, akkor nincs teendĹ, simĂĄn css-bĹl oldĂłdik meg
				} else if (o.modalPosition == "none") {
					return;
				}
			}

//			a hĂłnap napjainak szĂĄma â vissza [1...31]
			function getMonthLength(dateObj) {
				var thisMonth = dateObj.month + 1,
					monthLength = 1;

				for (var i = 1; i <= 32; i++) {
					if (thisMonth == new Date([dateObj.year, dateObj.month + 1, i + 1].join("/")).getMonth() + 1) {
						monthLength++;
					}
				}

				return monthLength;
			}

//			a tĂśmb legutolsĂł elemĂŠt a vĂŠgĂŠrĹl az elsĹ helyre mozgatja
			function loopArray(array, shift) {

				if (shift > 0) {
					for (var i = 0; i < shift; i++) {
						array.unshift(array[array.length - 1]);
						array.pop();
					}
				}
				return array;
			}

//			visszaadja a kezdĹnapot figyelembevĂŠve a nap nevĂŠt [0...6]
			function getTrueDay(date) {

				var defaultWeekDayOrder = [1,2,3,4,5,6,0],				// usa alapĂĄllapot
					trueWeekDayOrder = defaultWeekDayOrder.slice(0),	// valĂłs sorrendhez mĂĄsolat
					shift = 0;											// elsolĂĄs alapĂĄllapothoz kĂŠpest

				// eltolĂĄsnak megfelelĹ ĂŠrtĂŠk beĂĄllĂ­tĂĄsa
				if (lang.firstDayOfWeek.toUpperCase() == "monday".toUpperCase())	{ shift = 1; }
				if (lang.firstDayOfWeek.toUpperCase() == "tuesday".toUpperCase())	{ shift = 2; }
				if (lang.firstDayOfWeek.toUpperCase() == "wednesday".toUpperCase())	{ shift = 3; }
				if (lang.firstDayOfWeek.toUpperCase() == "thursday".toUpperCase())	{ shift = 4; }
				if (lang.firstDayOfWeek.toUpperCase() == "friday".toUpperCase())	{ shift = 5; }
				if (lang.firstDayOfWeek.toUpperCase() == "saturday".toUpperCase())	{ shift = 6; }

				loopArray(trueWeekDayOrder, shift);														// a shift ĂŠrtĂŠknek megfelelĹen odĂĄbb csĂşsztatja a kezdĹnapot
				return trueWeekDayOrder.indexOf(defaultWeekDayOrder.indexOf(date.getDay()));			// Ăśsszeveti az Ăşjat az eredetivel ĂŠs a mĂłdosĂ­tott napkezdetnek megfelelĹen adja vissza az aktuĂĄlis nap nevĂŠt
			}

//			legenerĂĄlja adott havi nĂŠteget
			function setMonth (dateObj) {

				var emptyDaysBefore = new Date([dateObj.year, dateObj.month + 1, 1].join("/")).getDay() - 1,
					emptyDaysAfter = 6 - getTrueDay(new Date([dateObj.year, dateObj.month + 1, getMonthLength(dateObj)].join("/")));

				// hĂłnap ĂźrĂ­tĂŠse
				modalMonth = modalBody.find("." + o.selector.monthClass);

				// dinamikus elemek ĂşjragenerĂĄlĂĄsa
				modalMonth.empty();
				modalDayList = $("<ul/>").addClass(o.selector.dayListClass);
				modalMonthDay = $("<li/>").addClass(o.selector.dayClass);
				modalWeekday = $("<ul/>").addClass(o.selector.weekDayClass);
				modalWeekdayDay = $("<li/>").addClass(o.selector.dayClass);

				// ĂŠv ĂŠs hĂłnap megjelenĂ­tĂŠse ha nem select kerĂźl a helyĂźkre
				modalYearSelector.text( dateObj.year );
				modalMonthSelector.text( lang.monthNames[dateObj.month] );

				// hĂŠt napneveinek feltĂśltĂŠse
				for (var i = 0; i < o.dayBreak; i++) {
					modalWeekday.append(
						modalWeekdayDay.clone().text( lang.dayShortNames[i] )
					);
				}

				// elĹzĹ hĂłnap Ăźres napjainak feltĂśltĂŠse ha van
				for (var i = 0; i < emptyDaysBefore; i++) {
					modalDayList.append(
						modalMonthDay.clone().append( $("<span/>")).addClass(o.selector.dayEmptyClass)
					)
				}

				// hĂłnap napjainak feltĂśltĂŠse
				for (var i = 0; i < getMonthLength(dateObj); i++) {

//					console.log( objectToDate({year: dateObj.year, month: dateObj.month, day: i}).getDay() );

					modalDayList.append(
						modalMonthDay.clone().append(
							$("<span/>").append(
								$("<a/>", {href:"#"}).text(i + 1).attr({
									"data-year": dateObj.year,
									"data-month": dateObj.month + 1,
									"data-day": i + 1,
									"data-dayname": lang.dayNames[ getTrueDay( objectToDate({year: dateObj.year, month: dateObj.month, day: i}) ) ],
									"data-dayshortname": lang.dayShortNames[ getTrueDay( objectToDate({year: dateObj.year, month: dateObj.month, day: i}) ) ]
								})
							)
						).addClass(function() {
								if ([6,0].indexOf( objectToDate({year: dateObj.year, month: dateObj.month, day: i}).getDay() ) > -1) {
									return o.selector.dayWeekendClass;
								}
							})
					);
				}

				// todo kĂśvetkezĹ hĂłnap Ăźres napjainak feltĂśltĂŠse ha van
				for (var i = 0; i < emptyDaysAfter; i++) {
					modalDayList.append(
						modalMonthDay.clone().append( $("<span/>")).addClass(o.selector.dayEmptyClass)
					)
				}

				// napok beĂĄgyazĂĄsa
				modalBody.prepend( modalMonth.prepend( modalDayList ).prepend( modalWeekday ) );

				// napokhoz kĂśtĂśtt esemĂŠnyek beĂĄllĂ­tĂĄsa
				setDayEventhandler();
			}

//			felhĂşzza leading zeroval a megadott szĂĄmot a size-ban megadott mĂŠretig
			function pad(number, size) {
				var num = number.toString();
				for (var i = 1; i <= (size - number.toString().length); i++) { num = "0" + num; }
				return num;
			}

//			visszaĂ­rja az eredmĂŠnyt
			function writeResult(item) {

				var value = item.attr("data-year") + "-" + pad(item.attr("data-month"), 2) + "-" + pad(item.attr("data-day"), 2);

				// ha az ĂłravĂĄlasztĂł is be van kapcsolva
				if (o.timeSelector) {
//					console.log(modalTimeSelectorField);
					value += lang.dateTimeDivider + modalTimeSelectorField.val();
				}

				hideModal();										// panel elrejtĂŠse
				datePicker.val(value).attr("datetime", value);		// eredmĂŠny visszaĂ­rĂĄsa az inputba
			}

//			beĂĄllĂ­tja az esemĂŠnykezelĹket
			function setDayEventhandler() {
				var day = modalMonth.find("." + o.selector.dayClass + " a");

				day.on("mousedown", function(e) {
					var selectedDay = $(this);
					e.preventDefault();
					e.stopPropagation();
					writeResult(selectedDay);
				});
			}

//			date picker modal megjelenĂ­tĂŠse, megjelĂślĂŠse target esetĂŠn
			function showModal () {
				// ha van target megadva, hozzĂĄadja az open classt
				if (o.target) {
					modalTarget.addClass(o.selector.targetOpenClass);

					// ha nincs, akkor a modalhoz adja az open classt
				} else {
					datePickerModal.addClass(o.selector.modalOpenClass);
				}
			}

//			date picker modal elrejtĂŠse, megjelĂślĂŠs megszĂźntetĂŠse target esetĂŠn
			function hideModal () {
				// ha van target megadva, hozzĂĄadja az open classt
				if (o.target) {
					modalTarget.removeClass(o.selector.targetOpenClass);

					// ha nincs, akkor a modalhoz adja az open classt
				} else {
					datePickerModal.removeClass(o.selector.modalOpenClass);
				}
			}

//			esemĂŠnykezelĹk beĂĄllĂ­tĂĄsa
			function setEventhandler() {

//				datePickerModal.on({
//						"click, mousedown": function (e) {
//							e.stopPropagation();
//						}
//					});

				// esemĂŠnyek az input mezĹn
				datePicker.on({
					"focus click": function (e) {
//						e.stopPropagation();
						showModal();
					},
					blur: function () {
						var st = setTimeout(function () {
							hideModal();
							st.clearTimeout;
						}, 10);
					},
					keydown: function (e) {
						// tab 9, esc 27
						if ([9, 27].indexOf(e.keyCode) > 0 ) {
							hideModal();
						}
					}
				});

				datePickerModal.find(o.selector.prev).on({
					mousedown: function(e) {
						e.preventDefault();
						e.stopPropagation();
						current.month--;
						if (current.month < 0) {
							current.year--;
							current.month = 11;
						}
						setMonth(current);
					},
					click: function (e) {					// miutĂĄn release-re ugrik href-re, emiatt ezt blokkolni kell
						e.preventDefault();
						e.stopPropagation();
					}
				});

				datePickerModal.find(o.selector.next).on({
					mousedown: function(e) {
						e.preventDefault();
						e.stopPropagation();
						current.month++;
						if (current.month > 11) {
							current.year++;
							current.month = 0;
						}
						setMonth(current);
					},
					click: function (e) {					// miutĂĄn release-re ugrik href-re, emiatt ezt blokkolni kell
						e.preventDefault();
						e.stopPropagation();
					}
				});
			}

			// alapbeĂĄllĂ­tĂĄsok elvĂŠgzĂŠse
			function init(dateObj) {
				setModal();				// modal legenerĂĄlĂĄsa
				setMonth(dateObj);		// adott hĂłnap szerinti tartalom legenerĂĄlĂĄsa
				setEventhandler();			// esemĂŠnyek beĂĄllĂ­tĂĄsa
			}

			// kezdĹnap beĂĄllĂ­tĂĄsa
			current = today;

			// datePicket indĂ­tĂĄsa
			init(today);
		});
	};

} (jQuery));

;/*
	@desc		Ajax source loader
	@tested

	todo		megoldani rekurzĂ­v fĂźggvĂŠnyhĂ­vĂĄs problĂŠmĂĄjĂĄt
	todo		onloadra event triggert csinĂĄlni
	todo		kiprĂłbĂĄlni, hogy mi van ha ajahĂ­vĂłs diven belĂźl alapbĂłl is ajaxhĂ­vĂłs div van
*/

/*
	Research	http://stackoverflow.com/questions/16542595/jquery-plugin-to-apply-also-on-dynamically-created-elements
				http://hacks.mozilla.org/2012/05/dom-mutationobserver-reacting-to-dom-changes-without-killing-browser-performance/
				https://developer.mozilla.org/en-US/docs/Web/API/MutationObserver?redirectlocale=en-US&redirectslug=DOM/MutationObserver
				http://jsfiddle.net/7cqXC/9/
*/


/*
	Adott html elembe tĂślti a data-ajax-source-ban megadott url-t

	Example
	<div data-ajax-source="http://source-of-the-content"></div>
*/

(function( $ ){

	$.fn.esAjaxSource = function( options ) {

		var defaults = {
			dom_wrap: "[data-ajax-source]"
		};

		var o = $.fn.extend(true, {}, defaults, options);
		var wrap = this;

		if (this.length === 0) {
			wrap = $(o.dom_wrap);
		}

		//	remove attribute square brackets
		function ra( selector ) {
			var replaced = selector.replace(/\[/g, "").replace(/\]/, "");
			return replaced;
		}

//		$(wrap).load($(wrap).attr(ra(o.dom_wrap)), function(response, status, xhr) {
//			console.log("Ăł", $(this).find(o.dom_wrap));
//			$(this).find(o.dom_wrap).esAjaxSource();
//		});

		return wrap.each(function() {

			var container = $(this);

			if (container.attr(ra(o.dom_wrap)) !== "") {
				container.load(container.attr(ra(o.dom_wrap)), function(response, status, xhr) {
//					console.log(container.find(o.dom_wrap));
//					console.log($(this).find(o.dom_wrap));
//					container.find(o.dom_wrap).esAjaxSource()
				});
			}


//			$(this).trigger("esolr.ajaxsource.ready", this);
		});
//		}, $(o.dom_wrap));
	};

//	ajaxComplete.esolr.ajaxsource

//	to apply on ajax loaded content
//	$(document).on("ready.esolr.ajaxsource ajaxComplete.esolr.ajaxsource", function(){
//	$(document).on("ready.esolr.ajaxsource", function(){
//		$.fn.esAjaxSource();
//	});

} (jQuery));
;/*
	@desc		Ajax linking into html selector
	@tested
*/

/*
	Research
*/


/*
	A data-ajax-target-ben megadott wrapperbe tĂślti a href hivatkozĂĄsĂĄt

	Example
	<a href="http://target-link" data-ajax-target=".any-selector">Load content with ajax</a>
*/

(function( $ ){

	$.fn.esAjaxTarget = function( options ) {

		var defaults = {
			dom_wrap: "[data-ajax-target]"
		};

		var o = $.fn.extend(true, {}, defaults, options);
		var wrap = this;

		if (this.length === 0) {
			wrap = $(o.dom_wrap);
		}

		//	remove attribute square brackets
		function ra( selector ) {
			var replaced = selector.replace(/\[/g, "").replace(/\]/, "");
			return replaced;
		}

		$("body").on("click.esolr.ajaxtarget", o.dom_wrap, function(e){
			e.preventDefault();
			var link =Â $(this);

			if (link.attr(ra(o.dom_wrap)) !== "") {
				$(link.attr(ra(o.dom_wrap))).load(link.attr("href"), function() {});
			}
		});

		return wrap;
	};

//	to apply on ajax loaded content
//	$(document).on("ready.esolr.ajaxtarget ajaxComplete.esolr.ajaxtarget", function(){
//		$.fn.esAjaxTarget();
//	});

} (jQuery));;/*
	Character counter

	A source âinput or textareaâ and a target where the value appears needs to be added,
	otherwise it puts into a tag option.

	todo	lekĂłdolni
*/



(function ( $ ) {

	$.fn.esCharCounter = function( options ) {

		var defaults = {
			dom_wrap:	""
		};

		var o = $.extend(true, {}, defaults, options);
		var wrap = this;

		//	if there is no wrap added at fn call use default
		if (this.length === 0) {
			wrap = $(o.dom_wrap);
		}

		return wrap.each( function () {


		});
	};

	//	to apply on ajax loaded content
//	$(document).on("ready.esolr.tab ajaxComplete.esolr.tab", function(){
//		$.fn.esCharCounter();
//	});

} (jQuery));;/*
	todo lekezelni a szĂśkĹĂŠveket
	todo lekezelni a bĂśngĂŠszĹ alapnyelvĂŠt ĂŠs ahhoz igazĂ­tani
*/


(function () {
	//	aktuĂĄlis dĂĄtum kiĂ­rĂĄsa
	var esDate = {

		dateFormat:	"hu",

		getDate: function() {

			var month_hu = new Array(
				["januĂĄr", "jan"],
				["februĂĄr", "feb"],
				["mĂĄrcius", "mĂĄr"],
				["ĂĄprilis", "ĂĄpr"],
				["mĂĄjus", "mĂĄj"],
				["jĂşnius", "jĂşn"],
				["jĂşlius", "jĂşl"],
				["augusztus", "aug"],
				["szeptember", "szep"],
				["oktĂłber", "okt"],
				["november", "nov"],
				["december", "dec"]
			);

			var year = new Date().getFullYear();
			var month = new Date().getMonth();
			var day = new Date().getDate();

			return year + ". " + month_hu[month][0] + " " + day + ".";
		}
	};
} ());;/*	Example
*/

//	todo lekezelni, ha tĂşlfutottunk a dĂĄtumon: 0-t Ă­rni
//	todo lekezelni, hogy magyar dĂĄtumformĂĄtumot egyen meg ĂŠĂŠĂŠĂŠ/hh/nn alakban
//	todo ĂĄltalĂĄnosra megcsinĂĄlni, hogy ĂłrĂĄt, percet ĂŠs mĂĄsodpercet is mutasson


(function ( $ ) {

	$.fn.esBackCounter = function (y, m, d) {

		return this.each( function ( ) {

			var elem = $(this);
			var result;

			if ( elem.attr("data-backcounter-until") !== undefined ) {
				result = Math.round((new Date( elem.attr("data-backcounter-until") ) - new Date() ) / 1000 / 60 / 60 / 24);
			} else {
				result = Math.round((new Date( m + "/" + d + "/" + y ) - new Date() ) / 1000 / 60 / 60 / 24);
			}

			elem.text( result );
		});
	};

} (jQuery));;//
//	esolr designer mĂłd bekapcsolĂĄsa: body.data-design-mode="true"
//	megjelenĂ­ti a grid-eket ĂŠs kezeli a baseline shift-et
//	attributes:	data-baseline-shift
//


(function( $ ){

	$.fn.esDesignMode = function( options ) {

		var defaults = {
			dom_wrap: "[data-design-mode]",
			baseline_shift: "0",
			grid: {
				columns: "12"
			}
		};

		var o = $.fn.extend(true, {}, defaults, options);
		var wrap = this;

		if (this.length === 0) {
			wrap = $(o.dom_wrap);
		}

		//	remove attribute square brackets
		function ra( selector ) {
			var replaced = selector.replace(/\[/g, "").replace(/\]/, "");
			return replaced;
		}

		return wrap.each(function() {

			//	if design mode is turned on
			if ($(this).attr(ra(o.dom_wrap)) === "true" || $(this).attr(ra(o.dom_wrap)) === "True" || $(this).attr(ra(o.dom_wrap)) === "1") {

				if ($(this).attr("data-baseline-shift") !== undefined) {
					o.baseline_shift = $(this).attr("data-baseline-shift");

					$("body").css({
						"background-position": "100% " + o.baseline_shift + ", 100% " + o.baseline_shift
					});
				}

				$("body").prepend(
					$("<div>").addClass("esolr-grid-system")
						.prepend( $("<div>").addClass("row").prepend( function(){
							var columns = [];
							for (var i = 0; i < o.grid.columns; i++) {
								columns.push( $("<div>").addClass("column small-1").prepend( $("<div>").addClass("grid") ));
							}
							return columns;
						} ) )
				);
			}
		});
	};
} (jQuery));
;
// version:		2.0
// release notes:
//				â˘ javĂ­tva a json export bug, ami nem exportĂĄlta ki az area vagy fn tartalmĂĄt ha egy data-es-portlet elemĂźk volt
//				â˘ json exporternĂŠl megadhatĂł nem exportĂĄlandĂł attribĂştom (pl.: style)
// requirements:
//
// Az alĂĄbbi elemekbĹl ĂĄll:
//
//		[data-es-portlet-area]
//			Ezekbe lehet elhelyezni a [data-es-portlet] portleteket
//
//		[data-es-portlet-area][data-es-portlet-area-unused]0
//			vagy
//		[data-es-portlet-area="unused"] (esetleg = false, 0)
//			A nem tĂśrĂślhetĹ portletek forrĂĄskontĂŠnere, illetve ide kerĂźlnek vissza ha âtĂśrlĹdnekâ valamilyen esemĂŠnynĂŠl fogva.
//
//		[data-es-fn]
//			KlĂłnozhatĂł forrĂĄs funkciĂł csoport. Alapesetben tĂśbb portletet is tartalmazhat. Ha olyan effektet
//			szeretnĂŠnk kĂŠszĂ­teni, amelyik csak egy portletet fogad, a portletek szĂĄmĂĄt adjuk meg paramĂŠterkĂŠnt.
//			ParamĂŠter megadĂĄsa nĂŠlkĂźl korlĂĄtlan szĂĄmĂş elemet fogad.
//			pl.:	[data-es-fn="1"] egy portletet fogadĂł fn esetĂŠn
//					[data-es-fn] korlĂĄtlan portletet fogadĂł fn esetĂŠn
//					[data-es-fn="5"] maximum Ăśt elemet fogadĂł portlet esetĂŠn
//
//			[data-es-fn="slider"]		slider funkciĂł
//			[data-es-fn="portlettab"]	portlet tab funkciĂł
//			[data-es-param]  paramĂŠterek > [data-es-fn-param]?
//
//		[data-es-portlet], [data-es-portlet="portlet_type"]
//			A portletkezelĹ csak egy tĂ­pust mozgat: [data-es-portlet]
//			Ebben a propertyben tĂĄroljuk el a portlet tĂ­pusĂĄt
//
// Az alĂĄbbi tulajdonsĂĄgok ĂĄllĂ­thatĂłk be, illetve lĂŠteznek:
//
//		[data-es-readonly]	A portlet-area-t csak olvashatĂłvĂĄ teszi, nem lehet bele elemeket hĂşzni.
//		[data-es-unremovable]	A portleteket tĂśrĂślhetetlennĂŠ teszi, csak mozgathatĂłk. A tĂśrĂśltek egy spec "unused" areĂĄba kerĂźlnek.
//		[data-es-cloneable]	KlĂłnozhatĂł portlet, rĂłla vele megegyezĹ tulajdonsĂĄgĂş pĂŠldĂĄnyokat hĂşzhatunk le.
//		[data-es-hidden]		Nem biztos, hogy kell, de esetleg beteszem

//	remove
//		1. sima tĂśrlĂŠs
//		2. ĂĄtmozgatĂĄs a nem hasznĂĄltak kĂśzĂŠ
//		3. ungroup
//
//	target
//		sima area
//		forrĂĄs area (tĂśrĂślteket fogad)
//
//	draggable
//		sima
//		klĂłnozhatĂł
//
//	fn-portlet
//		sima, mint egy mezei portlet
//		keretezĹ

//	Research
//	http://html5doctor.com/native-drag-and-drop/
//	http://www.techrepublic.com/blog/web-designer/learn-to-use-the-html5-drag-and-drop-api/
//	https://developer.mozilla.org/en-US/docs/DragDrop/Recommended_Drag_Types
//	http://stackoverflow.com/questions/15772249/jquery-pass-element-to-datatransfer-property
//	http://api.jquery.com/on/
//	http://stackoverflow.com/questions/9566322/bind-native-html5-dragstart-event-handler-and-access-datatransfer-using-jquery
//	http://stackoverflow.com/questions/9566322/bind-native-html5-dragstart-event-handler-and-access-datatransfer-using-jquery
//	http://www.html5rocks.com/en/tutorials/dnd/basics/
//	http://www.whatwg.org/specs/web-apps/current-work/multipage/dnd.html#dnd
//	http://stackoverflow.com/questions/3977596/how-to-make-divs-in-html5-draggable-for-firefox
//
//	Chrome drop esemĂŠny nem sĂźl el problĂŠma
//	http://www.quirksmode.org/blog/archives/2009/09/the_html5_drag.html
//	http://asheepapart.blogspot.hu/2011/11/html5-drag-and-drop-chrome-not-working.html
//	http://www.techrepublic.com/blog/web-designer/learn-to-use-the-html5-drag-and-drop-api/
//
//
//	For scrolling:
//	https://developer.mozilla.org/en-US/docs/Web/API/document.elementFromPoint
//	https://www.planbox.com/blog/news/updates/html5-drag-and-drop-scrolling-the-page.html
//	https://github.com/martindrapeau/jQueryDndPageScroll/blob/master/jquery.dnd_page_scroll.js

//	A draggelĂŠssel elveszik a cloneable ĂŠs a readonly ĂĄllapot is ha egyĂźtt lett megadva

//	hold	rekurzĂ­v visszatĂśrlĂŠs, mĂ­g ki nem tisztulnak a portletek ha egy olyan sorozatos egymĂĄsbaĂĄgyazĂĄs van, aminek a vĂŠgĂŠn csak egy gyermekelem van.
//	hold	megoldani, hogy csak egy vagy tĂśbb elemet tartalmazhasson
//	done	fn tĂśrlĂŠsekor a tartalmĂĄt is tĂśrĂślni, de ha unused, akkor nem
//	done	portlet tĂśrlĂŠskor levizsgĂĄlni, hogy a szĂźlĹ fn e ĂŠs ha igen, Ăźres-e, mert akkor tĂśrlĂŠs
//	done	a readonly-bĂłl is lehessen tĂśrĂślni, de unuse-olni ĂŠs unwrap-elni ne
//	todo	lehetĹsĂŠg beĂĄllĂ­tani, hogy mely fn portlet milyen egyĂŠb portletet fogadhat
//	todo	a row-column szerĹą mĹąkĂśdĂŠs nem jĂł
//	todo	mĂĄr lehĂşzott fn-portlet IS tud wrappelni, pedig nagyon nem kellene neki

(function ( $ ) {

	$.fn.esDnDPortlet = function ( options ) {

		var o = $.extend(true, {}, $.fn.esDnDPortlet.defaultOptions, options),
			portlet,								// normal portlet
			fn,										// fn portlet
			area,									// normal area
			selectedPortlet,
			targetPortlet,
			targetArea,
			removeBtn = $(o.f.remove.selector),		// remove button
			unuseBtn = $(o.f.unuse.selector),		// unuse button
			unwrapBtn = $(o.f.unwrap.selector);		// unwrap button


		function init() {
			portlet = $(o.portlet.selector);
			fn = $(o.fn.selector);
			area = $(o.area.selector);

			//	Makes draggable items compatible with HTML5 DnD API by adding draggable="true" property
			portlet.each(function(){
				$(this).attr("draggable", "true");
			});
		}

		//	Removes selector prefix (., #, []) if exists. Accept multiple selectors.
		function r( selector ) {
			return selector.replace(/\./g, "").replace(/\#/, "").replace(/\[/, "").replace(/\]/, "");
		}

		//	Returns the clean selector if it is #id, else "<empyt string>"
		function ifClass(selector) {
			if (selector[0] == ".") {
				return selector.replace(/\./g, "");
			} else {
				return "";
			}
		}

		//	Returns the clean selector if it is .class, else "<empyt string>"
		function ifID(selector) {
			if (selector[0] == "#") {
				return selector.replace(/\#/, "");
			} else {
				return "";
			}
		}

		//	Returns the clean selector if it is [attribute], else "<empyt string>"
		function ifAttr(selector) {
			if (selector[0] == "[" && selector[selector.length - 1] == "]") {
				return selector.replace(/\[/, "").replace(/\]/, "");
			} else {
				return "";
			}
		}

		//	Initialize scrolling helpers for DnD scrolling â turns on top and bottom sensitive areas durring scroll event
		function initHelpers() {

			$(o.helper.scroll.top.html, {
				id: ifID(o.helper.scroll.top.selector),
				class: ifClass(o.helper.scroll.top.selector)
			})
				.css(o.helper.scroll.top.css)
				.on({
					dragover: function(e){
						var scrollContainer = $(document, "html, body");
						var scrollTo = scrollContainer.scrollTop() + o.helper.scroll.speed * -1;
						scrollContainer.scrollTop(scrollTo);
					}
				})
				.appendTo(o.helper.scroll.top.to);

			$(o.helper.scroll.bottom.html, {
				id: ifID(o.helper.scroll.bottom.selector),
				class: ifClass(o.helper.scroll.bottom.selector)
			})
				.css(o.helper.scroll.bottom.css)
				.on({
					dragover: function(e){
						var scrollContainer = $(document, "html, body");
						var scrollTo = scrollContainer.scrollTop() + o.helper.scroll.speed;
						scrollContainer.scrollTop(scrollTo);
					}
				})
				.appendTo(o.helper.scroll.bottom.to);
		}

		//	Ha tĂśrlĂźnk egy elemet ĂŠs az db-bĹl generĂĄlt, akkor annak az ID-jĂŠt a fizikai tĂśrlĂŠs elĹtt eltĂĄrolja
		function idToTrash (item) {
			if (item.attr("id") !== o.newID && item.attr("id") !== undefined) {
				if ($.inArray(item.attr("id"), o.portletHandlerTrash) < 0) {
					o.portletHandlerTrash.push(item.attr("id"));
				}
			}
		}

		//	Replace two portlets
		//	todo Ezt az ADD-hoz hasonlĂłan fel kell tĂĄpolni
		function dndReplace(source, target) {
//			target.replaceWith(source);
//			dndInsert(dndClone(source), target);
//			dndAdd(target, source);
//			source.remove();
//			return true;
		}

		//	Remove normal portlet and moves uremovables to unused area
		function dndRemove(source) {

			var source = source.closest(o.portlet.selector);

			if (source.is(o.fn.selector)) {
				dndEmpty(source);
				return true;
			}

			idToTrash(source);
			source.remove();

			return source;
		}

		//	Empty (group) portlet
		//	Normal portlets will be removed, unremovables move to area.unused
		function dndEmpty(source) {

			var children = source.children(o.portlet.selector);

			if (children.length > 0) {

				children.each(function(){

					var child = $(this);

					if (child.is(o.unremovable.selector)) {
						dndUnuse(child)
					} else {
						dndRemove(child);
					}
				});
			}

			source.remove();
			return true;
		}


		//	Moves uremovables to unused area
		function dndUnuse(source) {

			var source = source.closest(o.portlet.selector);

			//	if this is an unremovable or identified portlet
			if (source.is(o.unremovable.selector)) {
				dndAppend(source, area.filter(o.area.unused.selector));
			}

			return source;
		}

		//	returns the number of children or false if empty
		function isEmpty(source) {
			var childrenCounter = source.children(o.portlet.selector).length;
			return childrenCounter > 0 ? false : true;
		}

		//	Return with cloned source
		function dndClone(source) {

			//	If source is NOT exists
			if (!source) { return false;}

			var clone = source.clone(true);
			clone.removeSelector(o.cloneable.selector).removeSelector(o.readonly.selector).attr("id", o.newID);			//	eSolr specific
			return clone;
		}

		//	Append source at the end of the target
		function dndAppend(source, target) {
			source.appendTo(target);
			return source;
		}

		//	Insert source before the target
		function dndInsert(source, target) {
			source.insertBefore(target);
			return source;
		}

		// Primary ADD function
		// This function is called at all drop events and
		// it contains the logic 								todo	kiszervezni egy tĂśmbbe, hogy paramĂŠterezhetĹ maradjon
		function dndAdd(source, target) {
			//console.log("dndAdd");

			//	If source or target NOT exists > stop
			if (!source || !target ) { return false; }

			//	If source is the same as the target
			if (source.is(target)) { return false; }

			//	If target is readonly > stop
			if (target.is(o.readonly.selector)) { return false; }

			//	If source is NOT unremovable but the target is area.unused > stop
			if (!source.is(o.unremovable.selector) && targetArea.is(o.area.unused.selector)) { return false; }

			//	If source is cloneable, fn but NOT fn-display and target is portlet
			if (source.is(o.cloneable.selector)
				&& source.is(o.fn.selector)
				&& !source.is(o.fn.display.selector)
				&& target.is(o.portlet.selector)) {

				dndWrap(dndClone(source), target);
				init();
				return source;
			}

			//	if source is cloneable
			if (source.is(o.cloneable.selector)) {
				dndAdd(dndClone(source), target);
				init();
				return source;
			}

			//
			/*if (source.is(o.fn.selector)
				&& !source.is(o.fn.display.selector)
				&& isEmpty(source)
				&& target.is(o.portlet.selector)) {
				dndInsert(source, target);
				dndAppend(target, source);
				return source;
			}*/

			//	If target is area
			if (target.is(o.area.selector)) {
				dndAppend(source, target);
				return source;
			}

			//	If target is a simple portlet
			dndInsert(source, target);
			return source;
		}

		//	Source wraps the target around
		function dndWrap(source, target) {
			dndAdd(source, target);
			dndAppend(target, source);
			return source;
		}

		//	Unwrap (ungroup) fn potlets which contans other portlets
		function dndUnwrap(source) {
			var wrapper = source.closest(o.fn.selector),
				wrappedItems = wrapper.children(o.portlet.selector);
			dndInsert(wrappedItems, wrapper);
			dndRemove(wrapper);
			return wrappedItems;
		}

		//	function to manipulate DnD behavior â TEMPORARY UNAVAILABLE
		function dndSetReadonly() {}
		function dndSetRW() {}
		function dndSetCloneable() {}


		//	add hover effect to portlet and area
		function addHover(item) {
			area.removeClass(ifClass(o.hover.selector));	// force remove hover state from areas
			if (!selectedPortlet.is(targetPortlet) && (selectedPortlet && targetPortlet || item && item.is(o.area.selector))) {
				item.addClass(ifClass(o.hover.selector));
			}
		}


		//	remove hover effect from portlet and area
		function removeHover(item) {
			if (selectedPortlet && targetPortlet || item && item.is(o.area.selector)) {
				item.siblings().andSelf().removeClass(ifClass(o.hover.selector));
			}
		}

		//	set the mouse pointer
		function setDragType(source) {
			if ((source.is(o.fn.selector) && !source.is(o.fn.display.selector) && source.is(o.cloneable.selector) && targetPortlet)
				|| (source.is(o.fn.selector) && !source.is(o.fn.display.selector) && !source.is(o.cloneable.selector) && targetPortlet && isEmpty(source))) {
				return "link"
			}
			return "copy";
		}


		//	handling DnD effect
		//	this is the complex logic which item goes where to
		function dragend() {
			dndAdd(selectedPortlet, targetArea && targetPortlet ? targetPortlet : targetArea);
			init();
			return true;
		}


		//	initialize portlets, areas and more
		//	set the helpers for scrolling during drag event
		init();
		initHelpers();


		//	Event handlers
		//	portlets, areas and buttons

		//	this is required for native HTML5 DnD because it is not supported by jQuery by default
		jQuery.event.props.push('dataTransfer');

		portlet
			.on({
				dragstart: function(e){

					e.stopPropagation();
//					e.dataTransfer.effectAllowed = "move";				// if this is allowed, dnd in chrome not working
					e.dataTransfer.setData("none", undefined);			// setting data is required to fire firefox's drag'n'drop events

					selectedPortlet = $(this);

					targetArea = selectedPortlet.closest(o.area.selector);
					addHover(targetArea);

					//	show drog helper
					$(o.helper.scroll.top.selector + ", " + o.helper.scroll.bottom.selector).show();
				},
				dragenter: function(e){},
				dragover: function(e){

					e.preventDefault();									// necessary to catch drop event
					e.stopPropagation();
					e.dataTransfer.dropEffect = setDragType(selectedPortlet);

//					targetPortlet = $(this).is(selectedPortlet) ? undefined : $(this);
					targetPortlet = $(this);

					if (targetPortlet) {
						targetArea = targetPortlet.closest(o.area.selector);
					} else {
						targetArea = selectedPortlet.closest(o.area.selector);
					}

					addHover(targetPortlet);
					addHover(targetArea);

					return false;
				},
				dragleave: function(e){
					removeHover(targetPortlet);
				},
				drop: function(e){
					e.stopPropagation();
//					e.dataTransfer.dropEffect = "copy";

					dragend();
					removeHover(targetPortlet);
					removeHover(targetArea);

//					return false;
				},
				dragend: function(e){
					e.stopPropagation();
//					e.dataTransfer.dropEffect = "copy";

					selectedPortlet = undefined;

					//	hide scroll helper
					$(o.helper.scroll.top.selector + ", " + o.helper.scroll.bottom.selector).hide();
				}
			}).end()
			.filter(fn)
			.on("dragover", function(e){
			});

		area
			.on({
				dragstart: function(e){},
				dragenter: function(e){
					e.preventDefault();
				},
				dragover: function(e){

					e.preventDefault();
					e.dataTransfer.dropEffect = setDragType(selectedPortlet);

					removeHover(targetArea);
					targetArea = $(this);
					targetPortlet = undefined;
					addHover(targetArea);
				},
				dragleave: function(e){
					removeHover(targetArea);
				},
				drop: function(e){
					dragend();
					removeHover(targetArea);
				}
			});


		removeBtn.each(function(){

			$(this).on("click", function(e){
				e.preventDefault();
				dndRemove($(this));
			});
		});

		unuseBtn.each(function(){

			$(this).on("click", function(e){
				e.preventDefault();
				dndUnuse($(this));
			});
		});

		unwrapBtn.each(function(){

			$(this).on("click", function(e){
				e.preventDefault();
				dndUnwrap($(this))
			});
		});
	};

	$.fn.esDnDPortlet.defaultOptions = {
		portletHandlerTrash: [],			// nem newID-val rendelkezĹ, azaz mĂĄr eltĂĄrolt, de tĂśrĂślt elemek azonosĂ­tĂłja
		newID:				"0",			// default value of newly created items
		area: {
			proto:			"portlet-area",
			selector:		"[data-es-portlet-area]",
			unused: {
				selector:	"[data-es-portlet-area-unused]"
			}
		},
		portlet: {
			proto:			"portlet",
			selector:		"[data-es-portlet]"
		},
		fn: {
			proto:			"portlet-fn",
			selector:		"[data-es-fn]",
			display: {
				selector:	"[data-es-fn='display']"
			}
		},
		unremovable: {
			selector:		"[data-es-unremovable]"
		},
		readonly: {
			selector:		"[data-es-readonly]"
		},
		cloneable: {
			selector:		"[data-es-cloneable]"
		},
		hover: {
			selector:		".es-item-hover"
		},
		f: {
			remove: {
				selector:	"[data-es-portlet-remove]"
			},
			unuse: {
				selector:	"[data-es-portlet-unuse]"
			},
			unwrap: {
				selector:	"[date-es-fn-ungroup]"
			}
		},
		helper: {
			scroll: {
				speed:		30,
				top: {
					html:		"<div />",
					selector:	"#dnd-scroll-helper-top",
					css:		{
						position: "fixed",
						left: 0, right: 0, top: 0,
						width: "100%", height: "20px",
						display: "none",
						opacity: ".85",
						"z-index": 99999
					},
					to: "body"
				},
				bottom: {
					html:		"<div />",
					selector:	"#dnd-scroll-helper-bottom",
					css:		{
						position: "fixed",
						left: 0, right: 0, bottom: 0,
						width: "100%", height: "20px",
						display: "none",
						opacity: ".85",
						"z-index": 99999
					},
					to: "body"
				}
			}
		}
	};


	//	eltĂĄvolĂ­tja az adott selectort az attribĂştumok kĂśzĂźl
	$.fn.removeSelector = function ( selector ) {

		return $(this).each(function(){

			var item = $(this),
				removableAttr;

			if (selector) {

				if (selector[0] == "#" && selector.substr(1) == item.attr("id")) {
					removableAttr = "id";

				} else if (selector[0] == "." && selector.substr(1) == item.attr("class")) {
					removableAttr = "class"

				} else if (selector[0] == "[" && selector[selector.length-1] == "]" && item.filter(selector).length > 0) {
					removableAttr = selector.substr(1, selector.length-2);
				}

				item.removeAttr(removableAttr);
			}
		});
	};


	$.fn.toObject = function (item) {

		/*
		 Ez a fĂźggvĂŠny a megadott jquery wrapper alapjĂĄn generĂĄl egy objektumot,
		 mely kĂśveti a html struktĂşrĂĄt ĂŠs objektum propertikĂŠnt eltĂĄrolja azok attribĂştumait.
		 A generĂĄlĂĄsnĂĄl csak a portletek szempontjĂĄbĂłl nevezetes elemeket veszi figyelembe:
		 â˘ portlet-area
		 â˘ portlet-group
		 â˘ portlet

		 pl.: $.fn.portletHandler.toObject("[data-es-portlet-area]:not([data-es-portlet-area-unused])");

		 http://stackoverflow.com/questions/1181575/javascript-determine-whether-an-array-contains-a-value
		 */

		var denied_attributes = {
			style: "false"
		};

		var arr = new Array();

		$(item).each(function(){

			var obj = {};

			//  bepakolja egy objektumba az elem attribĂştuait
			for (var k in this.attributes) {

				if (this.attributes.hasOwnProperty(k) && this.attributes[k].name !== undefined && !(this.attributes[k].name in denied_attributes)) {
					obj[this.attributes[k].name] = this.attributes[k].value;
				}
			}

			//  ĂŠs ha vannak benne tovĂĄbbi elemek, berĂĄmolja egy objektumba
			if ($(this).children().length > 0) {
				obj.content = $.fn.toObject($(this).children());
			}

			//  portlet tĂ­pusjelzĂŠs bekĂźldĂŠse
			if ($(this).attr("data-es-portlet-area") !== undefined) {													// ha portlet-area
				obj.proto = "portlet-area";																				// ellĂĄtja tĂ­pusjelzĂŠssel
				arr.push(obj);																							// ĂŠs a fentieket kiegĂŠszĂ­tve bepusholja

			} else if ($(this).attr("data-es-fn") !== undefined) {
				obj.proto = "portlet-fn";
				arr.push(obj);

			} else if ($(this).attr("data-es-portlet") !== undefined && $(this).attr("data-es-fn") == undefined && $(this).attr("data-es-fn-begin") == undefined) {
				obj.proto  = "portlet";
				arr.push(obj);
			}
		});

		return arr;
	};


	$.fn.toJSONString = function (item) {

		/*
		 A fĂźggvĂŠny alapmĹąkĂśdĂŠse nem plugin specifikus, azaz bĂĄrmilyen objektumbĂłl, tĂśmbbĹl ĂŠs tovĂĄbbi tĂ­pusbĂłl ĂĄllĂł
		 objektumot elfogad bemenetkĂŠnt. A portlekezelĹ speciĂĄlis mĹąkĂśdĂŠse miatt az elejĂŠn eltĂĄrolja a sablon nevĂŠt
		 (remplate_name), a sablont szerkesztĹ felhasznĂĄlĂł azonosĂ­tĂłjĂĄt (user_id) ĂŠs a nyelvet (lan).
		 */

		var js = "{" +
			"\"template_name\":\"" + template_name + "\"," +
			"\"user_id\":\"" + user_id + "\"," +
			"\"lan\":\"" + lan + "\"," +
			"\"trash\":" + ($.fn.esDnDPortlet.defaultOptions.portletHandlerTrash.length > 0 ? "[\"" + $.fn.esDnDPortlet.defaultOptions.portletHandlerTrash.join("\",\"") + "\"]": "[]") + "," +
			"\"areas\":[" + generateJSON(item) + "]}";

		function generateJSON (item) {

			var js = "";

			for (var key in item) {
				if (item.hasOwnProperty(key)) {
					if ( $.type(item[key]) === "object" ) {
						js += "{";
						if (sizeOf(item[key]) > 0) {
							js += generateJSON(item[key]);
						}
						js += "},";
					} else if ( $.type(item[key]) === "array" ) {
						js += "\"" + key + "\"" + ":[";
						if (sizeOf(item[key]) > 0) {
							js += generateJSON(item[key]);
						}
						js += "],";
					} else {
						js += "\"" + key + "\"" + ":" + "\"" + item[key] + "\",";
					}
				}
			}
			return js.replace(/\,\]/g, "]").replace(/\,\}/g, "}").substr(0, js.length - 1);								// kiszedi a kĂłsza vesszĹket a folyĂłszĂśvegbĹl ĂŠs a vĂŠgĂŠrĹl is
		}

		function sizeOf(obj) {
			var counter = 0;
			for (var k in obj) { if (obj.hasOwnProperty(k)) { counter++; } }
			return counter;
		}

		return js;
	};

} (jQuery));;/*
	@desc		Reset input field on parameter event (default is blure)
	@version	1.0
*/


(function( $ ) {

	$.fn.esInputReset = function ( options ) {

		var defaults = {
			triggerEvent: "blur"
		};

		var o = $.extend(true, {}, defaults, options);

		return this.each(function() {

			$(this).on(o.triggerEvent + ".esolr.input.reset", function() {
				$(this).val("");
			});
		});
	};
} (jQuery));;/*	Example

 */

(function ( $ ) {

	$.fn.esInputChar = function ( options ) {

		var defaults = {
			max: undefined
		};

		var o = $.extend(true, {}, defaults, options);

		return $(this).each( function () {

			var formItem = $(this);

			formItem.on("focus.esInputChar", function(){
				formItem.on("keyup.esInputChar", function(){
					if (formItem.val().length > o.max) {
						formItem.val(formItem.val().substr(0, o.max))
					}
				});
			});
		});
	};

} (jQuery));;/*
	@desc		Select to button group convert
	@tested		Safari, Chrome, Fireforx, Opera, IE

	todo		meg kellene jelĂślni a legenerĂĄlt scelectet is, hogy multiple-e vagy sem
	todo		az Ăźres text ĂŠrtĂŠkĹą option-t hagyja ki > van helyette reset
	todo		az Ăźres value ĂŠrtĂŠkĹą option-t hagyja ki > van helyette reset
	done		elsĂźtni a change esemĂŠnyt ha megvĂĄltozik a select
	todo		megoldani, hogy a class-nĂĄl megadott formĂĄzĂĄsokat vegye ĂĄt a generĂĄlt, vagy egy data-classâŚ be lehessen betenni a classokat
	todo		ajax postolĂĄst beletenni
	todo		lekezelni ha menet kĂśzben hĂ­zik a select
	todo		kezelni: <option disabled>
	todo		kezelni: <optgroup>, <optgroup disabled>
*/

/*
	Research	https://developer.mozilla.org/en-US/docs/Web/HTML/Element/progress
*/


/*
	Ez a fĂźggvĂŠny a normĂĄl selectbĹl horizotĂĄlis kapcsolĂłszerĹą gombsort csinĂĄl.
	Kezeli a multiselect select-eket ĂŠs ha kell azok mellĂŠ utolsĂł gombkĂŠnt egy reset-et is elhelyez
	ha a select rendelkezik data-multiple-reset kapcsolĂłval <select multiple data-multiple-reset>...

	Example

*/

(function ( $ ) {

	$.fn.esSelectBtn = function ( options ) {

		var defaults = {
			dom_wrap:		".select-btn",		//
			groupClass:		"select-btn-group",	//
			groupHTML:		"<div></div>",
			buttonClass:	"btn btn-select",	//
			buttonHTML:		"<a href='#'></a>",
			resetHTML:		"â",
			resetClass:		"reset",			//
			selectedClass:	"selected",			//
			reset:			undefined,
			copyClass:		true,
			hideFirst:		false,				// true|false â true esetĂŠn a lĂŠtrehozott btn elemek kĂśzĂźl elrejti az elsĹt
			selector: {
				default:		".select-btn",
				groupClass:		"select-btn-group",
				buttonClass:	"btn btn-select",
				resetClass:		"reset",
				selectedClass:	"selected"
			}
		};

		var o = $.extend(true, {}, defaults, options);
		var wrap = this;

		//	if there is no wrap added at fn call use default
		if (this.length === 0) {
			wrap = $(o.dom_wrap);
		}

		return wrap.each( function () {

			var select = $(this),
				options = select.children(),
				multiselect = select.prop("multiple"),
				container = $(o.groupHTML).addClass(o.groupClass);

			o.reset = select.is("[data-multiple-reset]");		// ha szeretnĂŠnk reset (tĂśrlĂŠs) gombot is

			// ĂĄtvezeti a select beĂĄllĂ­tĂĄsait a containerbe
			function syncContainer () {
				var buttons = container.children(),
					diff = o.hideFirst ? 1 : 0;								// kĂźlĂśnbsĂŠg options ĂŠs buttons elemszĂĄmĂĄban attĂłl fĂźggĹen, hogy az elsĹ rejtett-e

				buttons.removeClass(o.selector.selectedClass);			// leszedi a selected class-t az Ăśsszes gombrĂłl

				for (var i = 0; i <= buttons.length; i++) {					// ĂŠs visszaĂĄllĂ­tja a selected-nek megfelelĹen
					if (options.eq(i + diff).prop("selected")) {
						buttons.eq(i).addClass(o.selector.selectedClass);
					}
				}
			}

			select.hide().after(container);					// select elrejtve, Ăşj container lĂŠtrehozva
			options.each(function() {							// az option elemein vĂŠgiglĂŠpve lĂŠtrehozza a container elemeit

				var optionIdx = $(this).index();

				container
					.append(o.buttonHTML).children().eq(optionIdx).text(this.text)
					.addClass(function(){
						if (select.children().eq(optionIdx).attr("selected")) {
							return o.buttonClass + " " + o.selectedClass;
						} else {
							return o.buttonClass;
						}
					})
					.on("click.esolr.selectbtn", function(e){
						e.preventDefault();
						var btn = $(this),
							btnIndex = o.hideFirst ? btn.index() + 1: btn.index();		// ha az elsĹ elem rejtett, a container elemeinek index-ĂŠt eggyel nĂśvelni kell, hogy szinkronban maradjon a selecttel

						if (select.prop("multiple")) {
							if (options.eq(btnIndex).prop("selected")) {
								options.eq(btnIndex).prop("selected", false).change();
							} else {
								options.eq(btnIndex).prop("selected", true).change();
							}
						} else {
							options.eq(btnIndex).prop("selected", true).change();
						}
					});
			});

			// ha az elsĹ rejtve kell maradjon
			if (o.hideFirst) { select.next().children().first().remove(); }

			if (multiselect && o.reset) {
				container.append(o.buttonHTML).children().last().text(o.resetHTML).addClass(o.buttonClass).addClass(o.resetClass)
					.on("click.esolr.selectbtn", function(e){
						e.preventDefault();
						options.prop("selected", false).change();
					});
			}

			// ha a select maga vĂĄltozott, akkor ĂĄtvezeti a select beĂĄllĂ­tĂĄsait a containerbe
			select.change(function() { syncContainer(); });
		});
	};
} (jQuery));;/*
	desc		Select Direction
	ajax
	tested

	todo		Multiselecttel is megcsinĂĄlni
	todo		a selectnek oda-vissza mĹąkĂśdnie kellene
*/


/*
	SelectbĹl irĂĄnyvĂĄlasztĂł gombcsoportot csinĂĄl
*/


(function ( $ ) {

	$.fn.esSelectDir = function ( options ) {

		var defaults = {
			dom_wrap:			".select-dir",
			groupClass:			"select-dir-group",
			groupHTML:			"<div></div>",
			buttonClass:		"btn btn-dir",
			buttonHTML:			"<a href='#'></a>",
			selectedClass:		"selected",
			disabledClass:		"disabled",
			unusedClass:		"unused",
			dirClassPrefix:		"btn-dir-",
			directionValues: {
				auto:			"smart",
				center:			"center",
				top:			"top",
				topright:		"topright",
				right:			"right",
				bottomright:	"bottomright",
				bottom:			"bottom",
				bottomleft:		"bottomleft",
				left:			"left",
				topleft:		"topleft"
			},
			buttonOrder: [
				"topleft",		"top",		"topright",
				"left",			"center",	"right",
				"bottomleft",	"bottom",	"bottomright"
			]
		};

		var o = $.extend(true, {}, defaults, options);
		var wrap = this;

		//	if there is no wrap added at fn call use default
		if (this.length === 0) {
			wrap = $(o.dom_wrap);
		}

		return wrap.each( function () {

			var select = $(this);

			//	lĂŠtrehozza a csoportkontĂŠnert
			select.hide().after( $(o.groupHTML).addClass(o.groupClass) );

			//	a sorrendnek megfelelĹen lĂŠtrehozza az irĂĄnygombokat a megfelelĹ classokkal
			for (var i = 0; i < o.buttonOrder.length; i++) {

				//	lĂŠtrehoz egy irĂĄnygombot ĂŠs a selectnek megfelelĹen felparamĂŠterezi
				select.next().append( $(o.buttonHTML).addClass(o.buttonClass).addClass(function(){

					var classes = "";

					//	hozzĂĄadja az irĂĄnynak megfelelĹ class-t prefix-szel
					classes += " " + o.dirClassPrefix + o.directionValues[o.buttonOrder[i]];

					select.children().each(function(){

						var option = $(this);
						var value = option.val();

						if (value ==  o.directionValues[o.buttonOrder[i]]) {
							if (option.attr("selected")) {
								classes += " " + o.selectedClass;
							}
							if (option.attr("disabled")) {
								classes += " " + o.disabledClass;
							}
						}
					});

					return classes;

				}).on("click.esolr.selectdir", function(e){
						e.preventDefault();
						var btn = $(this);

						//	ha selectedre kattintok, akkor visszaĂĄll alapĂĄllapotba
						if (btn.hasClass(o.selectedClass)) {
							btn.siblings().addBack().removeClass(o.selectedClass);
							select.children().eq(0).prop("selected", true)

						//	ha Ăşj irĂĄnyt vĂĄlasztok, akkor azt kijelĂśli
						} else {
							btn.siblings().removeClass(o.selectedClass).end().addClass(o.selectedClass);

							//	kivĂĄlasztja a gombnak megfelelĹ selectet
							select.children().each(function(){
								var option = $(this);
								if (option.val() == o.directionValues[o.buttonOrder[btn.index()]]) {
									option.prop("selected", true);
								}
							});
						}

					}) );
			}
		});
	};

//	to apply on ajax loaded content
//	$(document).on("ready.esolr.selectdir ajaxComplete.esolr.selectdir", function(){
//		$.fn.esSelectDir();
//	});

} (jQuery));;
//
//	Research
//	http://www.w3schools.com/tags/ref_urlencode.asp
//	http://www.w3schools.com/jsref/jsref_encodeuricomponent.asp;//desc		Image crop
//ajaxload	tested
//autoload	yes

//A plugin csak img tageken fut vĂŠgig, azokon is csak a dom_wrap-ben szereplĹ attribĂştumĂşakon.
//
//Example


(function ( $ ) {

	$.fn.esImgCrop = function ( options ) {

		var defaults = {
			dom_wrap:		"[data-es-crop]",
			classPrefix:	"bg-align-",
			alignClass:		"bg-align"
		};

		var o = $.extend(true, {}, defaults, options);
		var wrap = $(o.dom_wrap);

		//	remove attribute square brackets
		function ra( selector ) {
			var replaced = selector.replace(/\[/g, "").replace(/\]/, "");
			return replaced;
		}

		//	minden img tagrĹl (ĂŠs csak arrĂłl!) leszedi a data-es-crop attribĂştumot ĂĄs ĂĄthelyezi a szĂźlĹre
		return wrap.each( function () {

			var _img = $(this);
			var isImg = _img.is("img");
			var positionClass = o.alignClass + " " + o.classPrefix + _img.attr(ra(o.dom_wrap));

			//	ha kĂŠp, akkor a szĂźlĹjĂŠhez rendeli a croppolĂĄsi classokat, mert a responsive image mĂĄr ĂĄtrĂĄmolta
			//	a sajĂĄt src-jĂŠt a szĂźlĹ bg-jĂŠbe
			if (isImg) {
				_img.parent().addClass(positionClass);

			//	ellenkezĹ esetben a tag kapja meg a croppolĂĄsra vonatkozĂł classokat
			} else {
				_img.addClass(positionClass);
			}
		});
	};

//	to apply on ajax loaded content
//	$(document).on("ready.esolr.imgcrop ajaxComplete.esolr.imgcrop", function(){
//		$.fn.esImgCrop();
//	});

} (jQuery));;/*
	todo	a paramĂŠterezĂŠs nem mĹąkĂśdikâŚ ellenĹrizni, miĂŠrt
*/

/*
	Example

	<div class="paginate-wrap">
		<div>âŚ</div>
		<div>âŚ</div>
		âŚ
	</div>


*/

/*
	Research	http://stackoverflow.com/questions/8073673/how-can-i-add-new-array-elements-at-the-top-of-an-array-in-javascript
*/

(function ( $ ) {

	$.fn.esPaginate = function ( options ) {

		var defaults = {
			dom_wrap:		".paginate-wrap",

			set: {
				itemNumber:		5,						// hĂĄny elemenkĂŠnt lapozzon
				maxPageNumber:	5,						// hĂĄny lapozĂłszĂĄm jelenjen meg â lehet nulla is
				currentPage:	1,						// melyik lapra ugorjon alapesetben (szĂĄmozĂĄs itt 1-tĹl kezdĹdik, nem 0-tĂłl)
				firstLast:		true,					// elsĹ ĂŠs utolsĂł gomb megjelenjen-e
				prevNext:		true,					// elĹzĹ ĂŠs kĂśvetkezĹ gomb megjelenjen-e
				position:		"after"					// before|after (inside|outside?)

			},

			p: {
				container: {
					html:	"<div></div>",
					class:	"pagination"
				},
				wrap: {
					html:	"<ul></ul>",
					class:	""
				},
				first: {
					html:	"<li><a href='#'>first</a></li>",
					class:	"first"
				},
				last: {
					html:	"<li><a href='#'>last</a></li>",
					class:	"last"
				},
				prev: {
					html:	"<li><a href='#'>previous</a></li>",
					class:	"prev"
				},
				next: {
					html:	"<li><a href='#'>next</a></li>",
					class:	"next"
				},
				page: {
					html:	"<li><a href='#'></a></li>",
					class:	"page"
				},
				currentClass:	"current",
				disabledClass:	"disabled"
			}
		};

		var o = $.extend(true, {}, defaults, options);
		var wrap = this;

//		console.log(o.p.first.html)
//		console.log(o.p.container.html)

		//	if there is no wrap added at fn call use default
		if (this.length === 0) {
			wrap = $(o.dom_wrap);
		}

		return wrap.each( function () {

			var wrapper = $(this);
			var items = $(this).children();
			var pages = Math.ceil(items.length / o.set.itemNumber);		// number of pages based on item / page
			var pagination;
			var current = o.set.currentPage - 1;						// -1 because this numbering begins with 1 instead of 0

			//	a paramĂŠtereknek megfelelĹen legenerĂĄlja az oldalszĂĄmokat ĂŠs elrejti az Ăśsszes elemet
			function init() {

				items.hide();

				pagination = $(o.p.container.html).addClass(o.p.container.class).append(
					$(o.p.wrap.html).addClass(o.p.wrap.class).append(function(){
						var pager = [];

						//	add a .page item for every itemNumber amount item
						for (var i = 0; i < pages; i++) {
							pager.push(
								$(o.p.page.html).addClass(o.p.page.class).text(i + 1).on("click.esolr.paginate", function(e){
									e.preventDefault();
									var currenPage = pagination.find("." + o.p.page.class).index($(this));
									setPage(currenPage);
								})
							);
						}

						//	add previous/next if enabled
						if (o.set.prevNext) {
							pager.unshift(
								$(o.p.prev.html).addClass(o.p.prev.class).on("click.esolr.paginate", function(e){
									e.preventDefault();
									setPage(current - 1);
								})
							);
							pager.push(
								$(o.p.next.html).addClass(o.p.next.class).on("click.esolr.paginate", function(e){
									e.preventDefault();
									setPage(current + 1);
								})
							);
						}

						//	add first/last if enabled
						if (o.set.firstLast) {
							pager.unshift(
								$(o.p.first.html).addClass(o.p.first.class).on("click.esolr.paginate", function(e){
									e.preventDefault();
									setPage(0);
								})
							);
							pager.push(
								$(o.p.last.html).addClass(o.p.last.class).on("click.esolr.paginate", function(e){
									e.preventDefault();
									setPage(items.length - 1);
								})
							);
						}

						return pager;
					})
				);

				//	embed pagination according to position setting (before|after)
				if (o.set.position == "before") {
//					wrapper.prepend(pagination);
					wrapper.before(pagination);
				} else {
//					wrapper.append(pagination);
					wrapper.after(pagination);
				}

				//	set default settins (pagination and items also)
				setPage(current);
			}

			//	beĂĄllĂ­tja az adott oldalszĂĄmot
			function setPage(pageNum) {

				//	checking pageNum parameter and correct if it is too small or large
				if (pageNum < 0) {
					current = 0;
				} else if (pageNum >= pages) {
					current = pages - 1;
				} else {
					current = pageNum;
				}

				//	sets the correct page number in pagination
				pagination.find("." + o.p.page.class).removeClass(o.p.currentClass).eq(current).addClass(o.p.currentClass);

				//	removes disabled class before sets the final one
				pagination.find("." + o.p.page.class).siblings().removeClass(o.p.disabledClass);

				//	sets disabled status if required
				if (current == 0) {
					pagination.find("." + o.p.first.class + ", ." + o.p.prev.class).addClass(o.p.disabledClass);
				} else if (current == pages - 1) {
					pagination.find("." + o.p.last.class + ", ." + o.p.next.class).addClass(o.p.disabledClass);
				}

				showItems(current);
			}

			//	megjelenĂ­ti az adott oldalszĂĄmnak megfelelĹ elemeket
			function showItems(pageNum) {

				items.hide();

				//	sets
				for (var i = pageNum * o.set.itemNumber; i < (pageNum + 1) * o.set.itemNumber; i++) {
					items.eq(i).show();
				}
			}

			//	ha tĂśbb elem van, mint a lapozĂĄshoz szĂźksĂŠgs minimĂĄlis ĂŠrtĂŠk vĂŠgrehajtja a lapozĂł funkciĂłt
			if (items.length > o.set.itemNumber) {
				init();
			}
		});
	};

} (jQuery));;/*
	@desc		Portlet to virtual tabbed portlet converter
	@version	1.0
	@author

	todo		todo lekezelni, ha a portletnek nincs cĂ­me
	todo		utolsĂł loopot kiszedni ĂŠs each-csel megoldani
	todo		portletkezelĹnek megfelelĹ szintaxissal parse-olni a paramĂŠtereket
*/


/*
	Expected structure:

	<div data-es-fn="portlet-tab" data-group-title="title" data-portlet-title="[no, 0, false]" data-selected="0">
		<div class="portlet">âŚ</div>
		<div class="portlet">âŚ</div>
	</div>

	<script>
		$.fn.esPortletTab();
	</script>
*/

(function ( $ ) {

	$.fn.esPortletTab = function ( options ) {

		var defaults = {
			dom_wrap:				"[data-es-fn='portlet-tab']",
			class: {
				portlet:			"portlet",
				portletTitle:		"portlet-title",
				groupTitle:			"portlet-group-title",
				tabs:				"tabs",
				tabSelected:		"selected"
			},
			attr: {
				groupTitle:			"data-group-title",
				portletTitle:		"data-portlet-title",
				tabSelected:		"data-selected"
			},
			defaultTab:				0
		};

		var o = $.extend(true, {}, defaults, options);
		var wrap = this;

		//	if there is no wrap added at fn call use default
		if (this.length === 0) {
			wrap = $(o.dom_wrap);
		}
		
		return wrap.each( function () {

//			fĂźlek helyĂŠnek kialakĂ­tĂĄsa
			$(this).prepend("<ul class='" + o.class.tabs + "'></ul>");			// lĂŠtrehozza az Ăźres ul.tabs-ot

			var tabCounter = $(this).children("." + o.class.portlet).length;	// megszĂĄmolja a .portlet-eket
			var tabs = $(this).find("." + o.class.tabs);
			var portlets = $(this).children().siblings("." + o.class.portlet);
			var selectedTab = o.defaultTab;

//			elsĹnek kivĂĄlasztott fĂźll megadĂĄsa ha a paramĂŠter ĂŠrtelmezhetĹ
			if ( $(this).attr(o.attr.tabSelected) !== undefined && $(this).attr(o.attr.tabSelected) >= 0 && $(this).attr(o.attr.tabSelected) < tabCounter ) {
				selectedTab = $(this).attr(o.attr.tabSelected);
			}

//			csoport cĂ­mĂŠnek megjelenĂ­tĂĄse ha van
			if ( $(this).attr(o.attr.groupTitle) !== undefined ) {
				$(this).prepend("<h1 class='" + o.class.groupTitle + "'>" + $(this).attr(o.attr.groupTitle) + "</h1>");
			}

//			portletek cĂ­mĂŠnek letiltĂĄsa ha a paramĂŠter ĂŠrtĂŠke: "no", 0, "false"
			if ( $(this).attr(o.attr.portletTitle) == "no" || $(this).attr(o.attr.portletTitle) == 0 || $(this).attr(o.attr.portletTitle) == "false" ) {
				$(this).find("." + o.class.portletTitle).hide();
			}

			portlets.hide();													// minden portletet elrejt

			for ( var i = 0; i < tabCounter; i++ ) {
				//	lĂŠtrehozza a portletek cĂ­mĂŠvel egyezĹ tabokat
				tabs.append("<li><a href='#'>" + tabs.siblings("." + o.class.portlet).eq(i).find("." + o.class.portletTitle).text() + "</a></li>");
				if ( i == selectedTab ) {
					tabs.children().eq(i).addClass(o.class.tabSelected);		// aktĂ­v tab megjelĂślĂŠse
					portlets.eq(i).show();										// az aktĂ­v portlet megjelenĂ­tĂŠse
				}
				tabs.children().eq(i).on("click.esolr.esportlettab", function( e ) {
					e.preventDefault();
					var currentTab = $(this).index();
					$(this).siblings().removeClass(o.class.tabSelected);		// .selected eltĂĄvolĂ­tĂĄsa a fĂźlekrĹl
					$(this).addClass(o.class.tabSelected);						// aktĂ­v tab megjelĂślĂŠse
					$(this).parent().siblings("." + o.class.portlet).hide()
						.eq(currentTab).show();									// megfelelĹ portlet megjelenĂ­tĂŠse
				});
			}
		});
	};

} (jQuery));;/*
	@desc		Responsive image loader for <img> tag or any other as background
	@ajaxload	tested
	@autoload	yes

	todo		tetszĹleges szĂĄmĂş tĂśrĂŠspontot hozzĂĄadni
	todo		egyelĹre csak div kontĂŠnerrel mĹąkĂśdik. Ha mĂĄs elembe teszem, megszakad a script futĂĄsa

*/


/*	Example

	<img src="small.png"
		 data-m-src="medium.png"
		 data-l-src="large.png"
		 data-xl-src="xlarge.png"
		 data-xxl-src="xxlarge.png"
		 class="js-responsive-img" />

	or

	 <div data-s-src="img/s.png"
		  data-m-src="img/m.png"
		  data-l-src="img/l.png"
		  data-xl-src="img/xl.png"
		  data-es-responsive
		  alt=""></div>
 */


(function ( $ ) {

	$.fn.esResponsiveImg = function ( options ) {

		var defaults = {
			dom_wrap:	"[data-es-responsive]",
			medium:		300,
			large:		600,
			xlarge:		900,
			xxlarge:	1200,
			attrM:		"data-m-src",
			attrL:		"data-l-src",
			attrXL:		"data-xl-src",
			attrXXL:	"data-xxl-src",
			s: {
				size:	300,
				attr:	"data-s-src"
			},
			m: {									// ez lesz majd a tetszĹleges tĂśrĂŠspont alapja, egyelĹre nincs funkciĂłja
				size:	300,
				attr:	"data-m-src"
			},
			l: {
				size:	600,
				attr:	"data-l-src"
			},
			xl: {
				size:	900,
				attr:	"data-xl-src"
			},
			xxl: {
				size:	1200,
				attr:	"data-xxl-src"
			},
			hiddenClass: {
				"-ms-filter":		"'progid:DXImageTransform.Microsoft.Alpha(Opacity=0)'",
				"filter":			"alpha(opacity=0)",
				"-webkit-opacity":	"0",
				"-moz-opacity":		"0",
				"opacity":			"0"
			},
			URLRegExp: [
				[/'/g,"%27"],
				[/,/g,"%2C"],
				[/ /g,"%20"],
				[/\(/g,"%28"],
				[/\)/g,"%29"]
			]
		};

		var o = $.extend(true, {}, defaults, options);
		var wrap = this;

		//	if there is no wrap added at fn call use default
		if (this.length === 0) {
			wrap = $(o.dom_wrap);
		}

		//	az URLRegExp tĂśmbben szereplĹ pĂĄrokat vĂŠgigcserĂŠli, ezzel biztonsĂĄgosabbĂĄ tĂŠve az URL-t
		function secureURL(URL) {

			if (!URL) { return false; }

			for (var i = 0; i < o.URLRegExp.length; i++) {
				URL = URL.replace(o.URLRegExp[i][0], o.URLRegExp[i][1]);
			}
			return URL;
		}

		return wrap.each( function () {

			var _img = $(this);
			var imgURLs = [_img.attr("src")||_img.attr(o.s.attr),
				_img.attr( o.m.attr ),
				_img.attr( o.l.attr ),
				_img.attr( o.xl.attr ),
				_img.attr( o.xxl.attr )];

			var parentBG = _img.attr("data-esolr-responsive") == "bg" || _img.attr("data-esolr-responsive") == "BG" ? true : false;
			var isImg = _img.attr("src") ? true : false;	// ellenĹrzi, hogy img tag-e vagy bĂĄrmi mĂĄs


//			Ha hiĂĄnyszik valamelyik tĂśrĂŠspont, az egyel kisebb ĂŠrtĂŠkĂŠt veszi fel

			for ( var i = 1; i < imgURLs.length; i++ ) {
				if ( imgURLs[i] == undefined ) {			// ==
					imgURLs[i] = imgURLs[i-1];
				}
			}

			var previousWidth = _img.width();
			var previousStatus = 0;
			var currentStatus = 0;

//			AktuĂĄlis ĂĄllĂĄs megĂĄllapĂ­tĂĄsa

			switch ( true ) {
				case (previousWidth < o.medium):
					currentStatus = 0;
					break;
				case (o.medium <= previousWidth && previousWidth < o.large):
					currentStatus = 1;
					break;
				case (o.large <= previousWidth && previousWidth < o.xlarge):
					currentStatus = 2;
					break;
				case (o.xlarge <= previousWidth && previousWidth < o.xxlarge):
					currentStatus = 3;
					break;
				case (o.xxlarge <= previousWidth ):
					currentStatus = 4;
					break;
			}

//			AktuĂĄlis ĂĄllĂĄs szerinti forrĂĄs betĂśltĂŠse ha img tag
			if (isImg) {
				_img.attr("src", imgURLs[ currentStatus ] );

//			Ha nem img tagrĹl van szĂł, ĂĄtemeli hĂĄttĂŠrkĂŠpnek
			} else {
				_img.css({
					"background-image": "url('" + secureURL(imgURLs[ currentStatus ]) + "')"
				});
			}

//			Ha a hĂ­vĂł attribĂştum ĂŠrtĂŠke "bg" vagy "BG", akkor ĂĄtemeli a szĂźlĹ elembe hĂĄttĂŠrkĂŠpkĂŠnt
			if (parentBG && isImg) {
				_img.css(o.hiddenClass).parent().css({
					"background-image": "url('" + secureURL(imgURLs[ currentStatus ]) + "')"
				});
			}

//			Ablak mĂŠretĂŠnek vĂĄltozĂĄsĂĄra, helyes kĂŠpmĂŠretek betĂśltĂŠse

			$(window).on("resize.esolr.responsive-img", function () {		// ha vĂĄltozik az event neve, akkor a slidernĂŠl is frissĂ­teni!

				var currentWidth = _img.width();

				if ( currentWidth !== previousWidth ) {

					switch ( true ) {
						case (currentWidth < o.medium):
							currentStatus = 0;
							break;
						case (o.medium <= currentWidth && currentWidth < o.large):
							currentStatus = 1;
							break;
						case (o.large <= currentWidth && currentWidth < o.xlarge):
							currentStatus = 2;
							break;
						case (o.xlarge <= currentWidth && currentWidth < o.xxlarge):
							currentStatus = 3;
							break;
						case (o.xxlarge <= currentWidth ):
							currentStatus = 4;
							break;
					}
					previousWidth = currentWidth;
				}

				if ( currentStatus !== previousStatus ) {
					previousStatus = currentStatus;

//					Ha img tagrĹl van szĂł
					if (isImg) {
						_img.attr("src", imgURLs[ currentStatus ] );

//					Ha nem img tagrĹl van szĂł, ĂĄtemeli hĂĄttĂŠrkĂŠpnek
					} else {
						_img.css({
							"background-image": "url(" + secureURL(imgURLs[ currentStatus ]) + ")"
						});
					}

//					ĂtemelĂŠs hĂĄttĂŠrkĂŠpkĂŠnt
					if (parentBG && isImg) {
						_img.parent().css({
							"background-image": "url('" + imgURLs[ currentStatus ] + "')"
						});
					}
				}
			});
		});
	};

//	to apply on ajax loaded content
//	$(document).on("ready.esolr.responsive-img ajaxComplete.esolr.responsive-img", function(){
//		$.fn.esResponsiveImg();
//	});

} (jQuery));;/*
	 Sets the height of an item to the same as the window.
	 Exceptions can be added as propery or parameter which decrease the height.

	 Usage with default method:

	 <div data-window-height> or <div data-window-height=".except, .except-2 > header, [data-except-3]">

	 <script>
		 $.fn.esSetWindowsHeight();
	 </script>

	 Usage with custom selector and parameter
	 âminusâ array contains optional exceptions decreasing the height as jquery wrap

	 <div class="splash">

	 <script>
		 $(".splash").esSetWindowsHeight({
			 minus: [
			 ".main-header"
			 ]
	 });
 </script>

 */
(function( $ ) {

	$.fn.esSetWindowsHeight = function ( options ) {

		var defaults = {
			dom_wrap: "[data-window-height]",
			dom_minHeight_wrap: "[data-window-height-min]",
			minus: undefined
		};

		var o = $.extend(true, {}, defaults, options);
		var wrap = this;

		if (this.length === 0) {
			wrap = $(o.dom_wrap);
		}

		//	todo levizsgĂĄlni, hogy az elem bal felsĹ pontja a kĂŠpernyĹn van-e vagy mĂĄr elscrolloztuk-e, mert Ă­gy furi ha az ablakmagassĂĄgot ĂĄtmĂŠretezzĂźk
		//	todo levizsgĂĄlni, hogy a benne lĂŠvĹ elemeknek mennyi az ĂśsszmagassĂĄga ĂŠs annĂĄl nem lehet kisebb;
		return wrap.each(function() {

			var item = $(this);
			var minusSum = 0;
			var minHeight = 0;

			//	remove attribute square brackets
			function ra( selector ) {
				var replaced = selector.replace(/\[/g, "").replace(/\]/, "");
				return replaced;
			}

			//	ha default o.dom_wrap alapjĂĄn hĂ­vjuk ĂŠs adunk meg kivĂŠtelt
			if (item.is(o.dom_wrap) && item.attr(ra(o.dom_wrap)) !== "") {
				//	ĂśsszeszĂĄmolja azoknak az elemeknek a magassĂĄgĂĄt, amik nem szĂĄmĂ­tanak bele a magassĂĄgba (pl. fejlĂŠc stb.)
				$(item.attr(ra(o.dom_wrap))).each(function(){
					minusSum =+ $(this).outerHeight();
				});
			}

//				window.alert(item.attr("data-window-height-min"));
//				window.alert(item.is(o.minHeight));

			if (item.is(o.dom_minHeight_wrap) && item.attr(ra(o.dom_minHeight_wrap)) !== "") {
				minHeight = $(item.attr(ra(o.dom_minHeight_wrap))).outerHeight();
			}

			//	ha nem default o.dom_wrap alapjĂĄn hĂ­vjuk ĂŠs paramĂŠterkĂŠnt adjuk ĂĄt a kivĂŠteleket
			if (o.minus !== undefined) {
				$(o.minus.join()).each(function(){
					minusSum =+ $(this).outerHeight();
				});
			}

			$(window).on("resize.esolr.setheight", function(){

				var newHeight = $(window).height() - minusSum;

//					console.log(item.attr("class"), "MagassĂĄg:", item.outerHeight(), "Min:", minHeight, "Ablak:", $(window).height() - minusSum);
//					console.log("M: ", item.outerHeight(), "WH: ", $(window).height() - minusSum, "NEW: ", newHeight);

				item.outerHeight(newHeight);
				if (newHeight > minHeight) {
					item.outerHeight(newHeight);
				}
			});

			$(window).trigger("resize.esolr.setheight");
		});
	};

//	$(document).ready(function(){
//		$.fn.esSetWindowsHeight();
//	});
} (jQuery));;/*
	Show Items on scroll

	Ha elĂŠr a scroll addig a pontig, hogy egy elem megjelenik, akkor adott elemhez hozzĂĄrendel egy class-t,
	vagy default befade-el.

	todo	lekĂłdolni
*/



(function ( $ ) {

	$.fn.esShowOnScroll = function( options ) {

		var defaults = {
			dom_wrap:	"data-es-videoload"
		};

		var o = $.extend(true, {}, defaults, options);
		var wrap = this;

		//	if there is no wrap added at fn call use default
		if (this.length === 0) {
			wrap = $(o.dom_wrap);
		}

		return wrap.each( function () {


		});
	};

	//	to apply on ajax loaded content
//	$(document).on("ready.esolr.tab ajaxComplete.esolr.tab", function(){
//		$.fn.esShowOnScroll();
//	});

} (jQuery));;/*
	@name:		Slider plugin for eSolr
	@version:		1.0
*/

/*
	MegjegyzĂŠs:
	A slider jobb ĂŠs bal bĂĄrmilyen lĂŠptetĂŠse esetĂŠn trigger-eli a responsive image ĂşjraszĂĄmolĂĄsĂĄt,
	mert kĂźlĂśnben nem frissĂźlnek azok a kĂŠpmĂŠretek.
*/

(function ( $ ) {

	$.fn.esSlider = function ( options ) {

		var defaults = {
			dom_wrap:			"[data-es-fn='slider']",
			containerClass:		"portlet-content",
			currentClass:		"current",
			prevClass:			"pager-prev",
			nextClass:			"pager-next",
			prevHTML:			"<div class='pager-prev'><a href='#'>âš</a></div>",
			nextHTML:			"<div class='pager-next'><a href='#'>âş</a></div>",
			counterClass:		"pager-counter",
			counterHTML:		"<ul class='pager-counter'></ul>",
			counterSubHTML:		"<li></li>",
			currentDefault:		0
		};

		var o = $.extend(true, {}, defaults, options);
		var wrap = this;

		//	if there is no wrap added at fn call use default
		if (this.length === 0) {
			wrap = $(o.dom_wrap);
		}

		return wrap.each( function () {

			var Slider = $(this);
			var Container = $(this).find("." + o.containerClass);
			var Current = Container.find("." + o.currentClass).index();
			var Counter = Container.children().length;

			//	csak akkor jelennek meg a vezĂŠrlĹk, ha tĂśbb lapozhatĂł elem is van
			if ( Counter > 1 ) {

				//	ha nincs default ĂŠrtĂŠk megadva html-ben, a currentDefault ĂŠrtĂŠkĂŠt veszi fel (0)
				if ( Container.find("." + o.currentClass).index() < 0 ) {
					Current = o.currentDefault;
					Container.children().eq(o.currentDefault).addClass(o.currentClass);
				}

				Slider.append(o.prevHTML).append(o.nextHTML);												//	Adding pager buttons
				Slider.append().append(o.counterHTML);														//	Adding counter container
				for ( var i = 0; i < Counter ; i++ ) {																			//	Adding counter items
					Slider.find("." + o.counterClass).append(o.counterSubHTML);
					Slider.find("." + o.counterClass).children().eq(Current).addClass(o.currentClass);
					Slider.find("." + o.counterClass).children().eq(i).on("click.esolr.slider", function( e ) {
						e.preventDefault();
						$(this).parent().parent().find("." + o.containerClass).children().removeClass(o.currentClass).hide().eq($(this).index()).addClass(o.currentClass).show();
						$(this).parent().children().removeClass(o.currentClass).eq($(this).index()).addClass(o.currentClass);

						//	ha responsive image is van benne
						$(window).trigger("resize.esolr.responsive-img");
					});
				}
				Container.children().hide().eq(Current).show();																//	Show current content panel

				var _prev = Slider.find("." + o.prevClass);
				var _next = Slider.find("." + o.nextClass);

				_prev.on("click.esolr.slider", function( e ) {

					e.preventDefault();

					var Counter = Container.children().length;
					var Current = Container.find("." + o.currentClass).index();
					var prevSlide = (Current == 0) ? Counter - 1 : --Current;

					//	kivĂĄlasztja a megfelelĹ panelt
					$(this).parent().find("." + o.containerClass).children().removeClass(o.currentClass).hide().eq(prevSlide).addClass(o.currentClass).show();
					//	beĂĄllĂ­tjaa megfelelĹ countert
					$(this).parent().find("." + o.counterClass).children().removeClass(o.currentClass).eq(prevSlide).addClass(o.currentClass);

					//	ha responsive image is van benne
					$(window).trigger("resize.esolr.responsive-img");
				});

				_next.on("click.esolr.slider", function( e ) {

					e.preventDefault();

					var Counter = Container.children().length;
					var Current = Container.find("." + o.currentClass).index();
					var nextSlide = (Current == Counter - 1) ? 0 : ++Current;

					//	kivĂĄlasztja a megfelelĹ panelt
					$(this).parent().find("." + o.containerClass).children().removeClass(o.currentClass).hide().eq(nextSlide).addClass(o.currentClass).show();
					//	beĂĄllĂ­tjaa megfelelĹ countert
					$(this).parent().find("." + o.counterClass).children().removeClass(o.currentClass).eq(nextSlide).addClass(o.currentClass);

					//	ha responsive image is van benne
					$(window).trigger("resize.esolr.responsive-img");
				});

			}
		});
	};
} (jQuery));;/*
	@name:		Slider pro plugin for eSolr
	@version:	1.0

	todo		slider lĂŠtrehozĂĄsa utĂĄn tĂśrĂślni a portletet
	todo		lekezelni, hogy van-e kĂŠp, mekkora a minimum magassĂĄg
	done		kapcsolhatĂł thumbnail
	todo		automatikus betĂśltĂŠs?
	todo		preloader: true|false
	todo		a thumbnailek szĂŠlessĂŠgĂŠt automatĂĄra ĂĄllĂ­tani [minimum ĂŠs maximum szĂĄm]
	todo		mi van ha tĂşl sok a thumbnail? thumbnailOverflow: enabled|disabled
	todo		navigĂĄciĂłs bogyĂłkĂĄk generĂĄlĂĄsa
	todo		Play/Pause button true|false
	todo		a nagy kĂŠp rĂĄlinkelĂŠse a valamelyik elemre, mert alapbĂłl azt nem viszi magĂĄval
	todo		egy kĂŠp esetĂŠn ne legyen anim
*/

/*
	MegjegyzĂŠs:
	A slider jobb ĂŠs bal bĂĄrmilyen lĂŠptetĂŠse esetĂŠn trigger-eli a responsive image ĂşjraszĂĄmolĂĄsĂĄt,
	mert kĂźlĂśnben nem frissĂźlnek azok a kĂŠpmĂŠretek.
*/

(function ( $ ) {

	$.fn.esSliderPro = function ( options ) {

		/*
		AzonosĂ­tani

			1) egy kontĂŠnert, amin belĂźl az ismĂŠtlĹdĹ elemek vannak (.portlet-content) > ebbĹl lesz a tartalom
			2) a kĂŠpeket vagy azok kontĂŠnerĂŠt > ebbĹl lesz a hĂĄttĂŠrkĂŠp, a tĂśbbit a helyĂŠn hagyja

		Mechanizmus

			A kontĂŠner(ek)-bĹl az elemeket az Ăşj helyĂźkre mĂĄsolom kĂźlĂśnvĂĄlasztva a hĂĄttĂŠrkĂŠpeket
			a szĂśveges tartalmaktĂłl ĂŠs
			A dom_wrap-en belĂźli elemeket azonnal elrejtjĂźk!!! Ăgy nem lesz a kellemetlen villĂłdzĂĄs.

		BeĂĄllĂ­tani

			1) az elsĹ ĂĄllapotot ha van kezdĹĂŠrtĂŠk, vagy ha nincs (.selected)
			2) autoloop be/ki
				a) loop hosszĂĄt [szĂĄm]
				b) timer be/ki
					â˘ timer tĂ­pusĂĄt (tĂśltĹcsĂ­k, szĂĄmlĂĄlĂł stb.)
				c) overStop be/ki â megĂĄll-e rolloverre
			3) thumbnail be/ki
				a) thumbnail szĂŠlessĂŠgĂŠt 100% / megjelenĂ­tett elemre
				b) thumbnail-re hint?, szĂśveg?
			4) ĂĄllapot pontok be/ki

		Lekezelni
			1) ha csak egy elem van
			2) maximum elemek szĂĄmĂĄt
			3) a maximĂĄlisan megjelenĂ­tett elemek szĂĄmĂĄt, ami nem kell, hogy egyenlĹ legyen a 2-vel
		*/
		/*
			Ăllapotok
			â˘ current [szĂĄm]
			â˘ ĂĄttĹąnĂŠs effekt [fade, slide, cube stb]
			â˘ preloader (?)
		*/


		var o = $.extend(true, {}, $.fn.esSliderPro.defaultOptions, options);
		var wrap = this;
//			wrap = this[0] ? $(this) : $(o.dom_wrap);						// letiltva, mert kĂźlĂśnben olyan slidert is elindĂ­t, amit nem kellene neki

//		console.log(wrap);


		//	if there is no wrap added at fn call use default


		return wrap.each( function () {

			var sliderFn = $(this),											// alap wrapper
				target = $(o.slider.target.selector).length > 0 ? $(o.slider.target.selector) : sliderFn,	// ha van target megadva, akkor oda hozza lĂŠtre a slidert, ha nincs, akkor a fĹ wrapperen belĂźl elsĹ elemkĂŠnt
				sourcePortlet = $(this).find(o.portlet_wrap),				// forrĂĄs portlet azonosĂ­tĂĄsa
				sceneSource = sliderFn.find(o.container_wrap).children(),	// ezek maguk a slider scene feldolgozandĂł elemei
				slider,														// generĂĄlt slider (lesz)
				scenes,														// scene kontĂŠner
				sceneLength,												// scene-ek szĂĄma
				thumbs,														// thumbnailek kontĂŠner
				visibleThumbs,												// egyszerre lĂĄthatĂł thumbnailek ĂŠs/vagy entry-k szĂĄma: vagy annyi ahĂĄny elem van (az Ăśsszes), vagy a thumbnail max ĂŠrtĂŠke
				current,													// az aktuĂĄlisan kivĂĄlasztott elem
				looping;													// setInterval vĂĄltozĂłja


			//	AlaplekĂŠpezĂŠs legenerĂĄlĂĄsa
			function init()Â {

				/*
					LĂŠtrehozĂĄs sorrendje:
					1. lĂŠtrehozza a scene containert
					2. lĂŠtrehozza a scene-item-et
					3. klĂłnozza a forrĂĄskĂŠpet a scenĂŠbe
					4. bemozgatja a forrĂĄstartalmat a scenĂŠbe
					5. bemozgatja a forrĂĄskĂŠpet a thumbnailbe
				*/

				slider = $(o.slider.wrap.html).addClass(o.slider.wrap.class);
				thumbs = $(o.slider.thumb.wrap.html).addClass(o.slider.thumb.wrap.class);

//				console.log( $(o.slider.target.selector).length );
//				console.log( slider );

				target.prepend( slider.append(function(){

					//	a scene-eket egy kontĂŠnerben adja vissza
					return $(this).append( $(o.slider.scene.wrap.html).addClass(o.slider.scene.wrap.class).append(function(){

						var scenesArray = [];	// ebbe gyĹąlnek az ĂĄtpakolandĂł scene elemek

						//	feltĂśltĹdik a scenesArray tĂĄblĂĄzat a lĂŠtrehozandĂł elemekkel
						sceneSource.each(function(){
							//	fetch the img_wrap and content_wrap and adds to scene-item
							scenesArray.push($(o.slider.scene.item.html).addClass(o.slider.scene.item.class)
								.append($(this).find(o.img_wrap).clone())												// hozzĂĄadja a klĂłn kĂŠpet
								.append($(this).find(o.content_wrap).clone()).hide());									// hozzĂĄadja a klĂłn szĂśveget
						});

						//	scene-ĂŠk szĂĄma
						sceneLength = scenesArray.length;

						current = -1 < o.set.current && o.set.current < sceneLength ? o.set.current : 0,

						//	egyszerre lĂĄthatĂł thumbnailek ĂŠs/vagy entry-k szĂĄma
						visibleThumbs = o.set.thumbnail.max || sceneLength;

						return scenesArray;
					}) );

				}).append(thumbs.append(function(){

						var images = [];	// ebbe gyĹąlnek az ĂĄtpakolandĂł image elemek

						//	feltĂśltĹdik az images tĂĄblĂĄzat a kĂŠpek klĂłnjaival ha be van kapcsolva a thumbnailek megjelenĂ­tĂŠse
						if (o.set.thumbnail.show) {
							sceneSource.each(function(){
								images.push(
									$(o.slider.thumb.item.html).addClass(o.slider.thumb.item.class)
										.append($(this).find(o.img_wrap).clone()										// hozzĂĄadja a klĂłn kĂŠpet
											.on("click.esolr.sliderpro", function(e){
												e.preventDefault();
												setCurrent($(this).parent().index());									// az aktuĂĄlis indexnek megfelelĹ
												loopStop();
//											})).css("width", (100 / sceneLength) + "%")
											}))
										.css("width", 100 / visibleThumbs + "%")										// a thumbnailek szĂŠlessĂŠgĂŠt az elemszĂĄmnak, vagy a paramĂŠterkĂŠnt megadott max elemszĂĄmnak megfelelĹen ĂĄllĂ­tja be
								);
							});
						} else {
							images = "";
						}

						return images;
					}))
				);


				//	a lĂŠtrehozott scene kontĂŠner azonosĂ­tĂĄsa
				scenes = slider.find("." + o.slider.scene.wrap.class);

				//	lapozĂłgombok megjelenĂ­tĂŠse
				if (o.set.navigation.show && sceneLength > 1) {

					slider.append($(o.slider.pager.prev.html).addClass(o.slider.pager.prev.class).on("click.esolr.sliderpro", function(e){
							e.preventDefault();
							loopStop();
							//	a loop miatt mindig + 1, ezĂŠrt a bal gombra nem csinĂĄlna semmi, amit Ă­gy megelĹzhetĂźnk
							if (looping !== undefined) {
								setCurrent(current - 2);
							} else {
								setCurrent(current - 1);
							}
							looping = undefined;

						})).append($(o.slider.pager.next.html).addClass(o.slider.pager.next.class).on("click.esolr.sliderpro", function(e){
							e.preventDefault();
							loopStop();

							//	a loop miatt mindig + 1, ezĂŠrt a jobb gombra kettĹt ugrana, amit Ă­gy megelĹzhetĂźnk
							if (looping !== undefined) {
								setCurrent(current);
							} else {
								setCurrent(current + 1);
							}
							looping = undefined;
						}));
				}

				//	todo beĂŠpĂ­teni
				//	play/pause button
				if (o.set.pause.show) {

					var pauseButton = $(o.slider.pause.html).addClass(o.slider.pause.class).on("click.esolr.sliderpro", function(e){
						e.preventDefault();
						loopStop();
					});

					var playButton = $(o.slider.play.html).addClass(o.slider.play.class).on("click.esolr.sliderpro", function(e){
						e.preventDefault();
						loopStart();
					});

//					slider.append( pauseButton );

//					if (o.set.navigation.show) {
//						slider.find("." + o.slider.pager.prev.class).after( pauseButton );
//					}
				}

				//	forrĂĄs portlet elrejtĂŠse
				if (!o.set.source.show) {
//					sourcePortlet.remove();
//					sceneSource.hide();
					sourcePortlet.hide();
				}

				// autopause aktĂ­v
				if (o.set.autopause) {
					sourcePortlet.on({
						mouseenter: function () {
							loopStop();
						},
						mouseleave: function () {
							loopStart();
						}
					});

					// ha a cĂŠl a targetben van
					if (o.slider.target !== undefined) {
						target.on({
							mouseenter: function () {
								loopStop();
							},
							mouseleave: function () {
								loopStart();
							}
						});
					}
				}

//				console.log(o.set.current);

				//	MĹąkĂśdĂŠs indĂ­tĂĄsa a paramĂŠtereknek megfelelĹen.
				//	Ha a loop be van kapcsolva, akkor beĂĄllĂ­tja a kezdĹt ĂŠs indĂ­tja a loopot
				if (o.set.loop.status) {
					setCurrent(current);
					loopStart();
				} else {
					setCurrent(current);
				}
			}


			//	BeĂĄllĂ­tja az aktuĂĄlis ĂĄllapotot
			function setCurrent(number) {

				//	az aktuĂĄlis ĂĄllapot beĂĄllĂ­tĂĄsa lekezelve a tĂşlcsordulĂĄsokat is
				switch (true) {
					case (number == undefined):
						current = 0;
						break;
					case (number < 0):
						current = sceneLength - 1;
						break;
					case (0 <= number && number < sceneLength):
						current = number;
						break;
					case (sceneLength == number):
						current = 0;
						break;
				}

				//	megfelelĹ slide beĂĄllĂ­tĂĄsa
				scenes.children().removeClass(o.currentClass).eq(current).addClass(o.currentClass);

				//	megfelelĹ thumbnail ĂŠs/vagy entry beĂĄllĂ­tĂĄsa
				setCurrentThumbnail(current);

				switch (o.set.effect.type) {
					case "none":
						scenes.children().hide().eq(current).show();
						break;
					case "dissolve":
						scenes.children().fadeOut(o.set.effect.length).eq(current).fadeIn(o.set.effect.length);
						break;
					case "slide":
						//	todo megcsinĂĄlni slide-olĂłsra
						break;
					case "class":
						//	todo megcsinĂĄlni class cserĂŠlgetĹsre
						break;
				}

				//	ha responsive image is van benne
				$(window).trigger("resize.esolr.responsive-img");
			}

			//	megfelelĹ thumbnail beĂĄllĂ­tĂĄsa annak fĂźggvĂŠnyĂŠben, hogy hĂĄny elem van ĂŠs/vagy hĂĄnyat engedĂŠlyeztĂźnk megjelenĂ­teni egy idĹben
			function setCurrentThumbnail(current) {

				var centerShift,															// megjelenĂ­tett thumbnailek vagy entry-k fixen ĂĄllĂł kĂśzĂŠppontja
					rangeStart,
					rangeEnd;

				if (o.set.thumbnail.max && o.set.thumbnail.max < sceneLength) {				// ha van megadva maximum ĂŠs tĂśbb elem van mint ahĂĄny az elemmaximum

					centerShift = Math.ceil(o.set.thumbnail.max / 2);						// ha pĂĄratlan â ha pĂĄros, lent felĂźlĂ­rĂłdik
					rangeStart = current - (centerShift - 1);								// range Start ha pĂĄratlan vagy pĂĄros
					rangeEnd = current + centerShift;									// range End ha pĂĄratlen â a pĂĄros, lent felĂźlĂ­rĂłdik

					if (Math.ceil(o.set.thumbnail.max / 2) == o.set.thumbnail.max / 2) {	// ha pĂĄros, akkor a kĂŠpzeletbeli kĂśzĂŠptĹl egyel jobbra legyen a fĂłkuszpont
						centerShift++;
						rangeStart = current - centerShift + 1;
						rangeEnd = current + centerShift - 1;
					}

					//	A current  pozĂ­ciĂłjĂĄnak megfelelĹen elrejti ĂŠs megjelenĂ­ti a lĂĄthatĂł thumb range-et
					if (o.set.thumbnail.show) {

						if (current <= centerShift - 1) {																	// az elejĂŠn vagyunk: elejĂŠtĹl visibleThumb-ig
							thumbs.children().hide().slice(0, visibleThumbs).show();
						}
						if (centerShift - 1 < current && current < sceneLength - centerShift) {								// kĂśzĂŠpen vagyunk: kĂśzĂŠpsĹ sĂĄv
							thumbs.children().hide().slice(rangeStart, rangeEnd).show();
						}
						if (sceneLength - centerShift - 1 < current) {														// vĂŠgĂŠn vagyunk
							thumbs.children().hide().slice(sceneLength - visibleThumbs, sceneLength).show();
						}
					}

					//	A current  pozĂ­ciĂłjĂĄnak megfelelĹen elrejti ĂŠs megjelenĂ­ti a lĂĄthatĂł entry range-et
					if (o.set.source.show) {

						if (current <= centerShift - 1) {																	// az elejĂŠn vagyunk: elejĂŠtĹl visibleThumb-ig
							sceneSource.hide().slice(0, visibleThumbs).show();
						}
						if (centerShift - 1 < current && current < sceneLength - centerShift) {								// kĂśzĂŠpen vagyunk: kĂśzĂŠpsĹ sĂĄv
							sceneSource.hide().slice(rangeStart, rangeEnd).show();
						}
						if (sceneLength - centerShift - 1 < current) {														// vĂŠgĂŠn vagyunk
							sceneSource.hide().slice(sceneLength - visibleThumbs, sceneLength).show();
						}
					}
				}

				thumbs.children().removeClass(o.currentClass).eq(current).addClass(o.currentClass);
				sceneSource.removeClass(o.currentClass).eq(current).addClass(o.currentClass);
			}

			function loopStart() {

				if (sceneLength == 1) { return; }		// ha csak egy elem van ne indĂ­tson loopot

				looping = setInterval(function(){
					current++;
					setCurrent(current);
				}, o.set.loop.length);
			}

			function loopStop() {
				if (sceneLength == 1) { return; }		// ha csak egy elem van ne stoppoljon loopot â ami nincs
				clearInterval(looping);
			}

			init();

			//	csak akkor jelennek meg a vezĂŠrlĹk, ha tĂśbb lapozhatĂł elem is van

		});
	};

	$.fn.esSliderPro.defaultOptions = {
		dom_wrap:			"[data-es-fn='sliderpro']",
		portlet_wrap:		".portlet",
		container_wrap:		".portlet-content",
		img_wrap:			".entry-featured",
		content_wrap:		".entry-content",

		currentClass:		"current",	// van kĂźlĂśnbsĂŠg?

		set: {
			current:		0,
			loop: {
				label:		"Looping",
				status:		true,
				length:		3000
			},
			thumbnail: {
				label:		"Thumbnails",
				show:		false,
				max:		undefined
			},
			counter: {
				label:		"Counter",
				show:		false			// mĂŠg inaktĂ­v
			},
			timer: {
				label:		"Timer visibility",
				show:		false			// mĂŠg inaktĂ­v
			},
			effect:	{
				label:		"Slider effect",
				type:		"none",			// none, dissolve, slide, class
				length:		2000			// length in ms
			},
			navigation: {
				label:		"Navigation elements",
				show:		true
			},
			autopause:		false,			// true|false â rolloverre megĂĄllĂ­tja a loopot
			pause: {
				label:		"Play/Pause button",
				show:		false			// mĂŠg inaktĂ­v
			},
			source: {
				show:		false
			}
		},

		slider: {
			wrap: {
				html:		"<div></div>",
				class:		"portlet slider",
				attr:		""
			},
			target: {
				selector:	undefined
			},
			scene: {
				wrap: {
					html:	"<div></div>",
					class:	"slider-scene",
					attr:	""
				},
				item: {
					html:	"<div></div>",
					class:	"slider-scene-item",
					attr:	""
				}
			},
			pager: {
				prev: {
					html:	"<a href='#'>âš</a>",
					class:	"slider-pager slider-pager-prev",
					attr:		""
				},
				next: {
					html:	"<a href='#'>âş</a> ",
					class:	"slider-pager slider-pager-next",
					attr:		""
				}
			},
			counter: {
				html:		"<ul></ul>",
				class:		"slider-counter",
				attr:		"",
				item: {
					html:	"<li></li>",
					class:	"slider-counter-item",
					attr:		""
				}
			},
			thumb: {
				wrap: {
					html:	"<div></div>",
					class:	"slider-thumb",
					attr:	""
				},
				item: {
					html:	"<div></div>",
					class:	"slider-thumb-item",
					attr:	""
				}
			},
			timer: {
				html:		"<div></div>",
				class:		"slider-timer",
				attr:		"",
				progress: {
					html:	"<div></div>",
					class:	"slider-timer-progress",
					attr:		""
				}
			},
			play: {
				html:		"<div>play</div>",
				class:		"slider-playpause slider-play",
				attr:		""
			},
			pause: {
				html:		"<div>pause</div>",
				class:		"slider-playpause slider-pause",
				attr:		""
			}
		}
	};

} (jQuery));;/*
	@name:		Slider pro plugin for eSolr
	@version:	1.0

	todo		slider lĂŠtrehozĂĄsa utĂĄn tĂśrĂślni a portletet
	todo		lekezelni, hogy van-e kĂŠp, mekkora a minimum magassĂĄg
	done		kapcsolhatĂł thumbnail
	todo		automatikus betĂśltĂŠs?
	todo		preloader: true|false
	todo		a thumbnailek szĂŠlessĂŠgĂŠt automatĂĄra ĂĄllĂ­tani [minimum ĂŠs maximum szĂĄm]
	todo		mi van ha tĂşl sok a thumbnail? thumbnailOverflow: enabled|disabled
	todo		navigĂĄciĂłs bogyĂłkĂĄk generĂĄlĂĄsa
	todo		Play/Pause button true|false
	todo		a nagy kĂŠp rĂĄlinkelĂŠse a valamelyik elemre, mert alapbĂłl azt nem viszi magĂĄval
	todo		egy kĂŠp esetĂŠn ne legyen anim
*/

/*
	MegjegyzĂŠs:
	A slider jobb ĂŠs bal bĂĄrmilyen lĂŠptetĂŠse esetĂŠn trigger-eli a responsive image ĂşjraszĂĄmolĂĄsĂĄt,
	mert kĂźlĂśnben nem frissĂźlnek azok a kĂŠpmĂŠretek.
*/

(function ( $ ) {

	$.fn.esSliderProOld = function ( options ) {

		/*
		AzonosĂ­tani

			1) egy kontĂŠnert, amin belĂźl az ismĂŠtlĹdĹ elemek vannak (.portlet-content) > ebbĹl lesz a tartalom
			2) a kĂŠpeket vagy azok kontĂŠnerĂŠt > ebbĹl lesz a hĂĄttĂŠrkĂŠp, a tĂśbbit a helyĂŠn hagyja

		Mechanizmus

			A kontĂŠner(ek)-bĹl az elemeket az Ăşj helyĂźkre mĂĄsolom kĂźlĂśnvĂĄlasztva a hĂĄttĂŠrkĂŠpeket
			a szĂśveges tartalmaktĂłl ĂŠs
			A dom_wrap-en belĂźli elemeket azonnal elrejtjĂźk!!! Ăgy nem lesz a kellemetlen villĂłdzĂĄs.

		BeĂĄllĂ­tani

			1) az elsĹ ĂĄllapotot ha van kezdĹĂŠrtĂŠk, vagy ha nincs (.selected)
			2) autoloop be/ki
				a) loop hosszĂĄt [szĂĄm]
				b) timer be/ki
					â˘ timer tĂ­pusĂĄt (tĂśltĹcsĂ­k, szĂĄmlĂĄlĂł stb.)
				c) overStop be/ki â megĂĄll-e rolloverre
			3) thumbnail be/ki
				a) thumbnail szĂŠlessĂŠgĂŠt 100% / megjelenĂ­tett elemre
				b) thumbnail-re hint?, szĂśveg?
			4) ĂĄllapot pontok be/ki

		Lekezelni
			1) ha csak egy elem van
			2) maximum elemek szĂĄmĂĄt
			3) a maximĂĄlisan megjelenĂ­tett elemek szĂĄmĂĄt, ami nem kell, hogy egyenlĹ legyen a 2-vel
		*/
		/*
			Ăllapotok
			â˘ current [szĂĄm]
			â˘ ĂĄttĹąnĂŠs effekt [fade, slide, cube stb]
			â˘ preloader (?)
		*/


		var o = $.extend(true, $.fn.esSliderProOld.defaultOptions, options);
		var wrap = this;
//			wrap = this[0] ? $(this) : $(o.dom_wrap);						// letiltva, mert kĂźlĂśnben olyan slidert is elindĂ­t, amit nem kellene neki

//		console.log(wrap);


		//	if there is no wrap added at fn call use default


		return wrap.each( function () {

			var sliderFn = $(this);											// alap wrapper
			var target = $(o.slider.target.selector).length > 0 ? $(o.slider.target.selector) : sliderFn;	// ha van target megadva, akkor oda hozza lĂŠtre a slidert, ha nincs, akkor a fĹ wrapperen belĂźl elsĹ elemkĂŠnt
			var sourcePortlet = $(this).find(o.portlet_wrap);				// forrĂĄs portlet azonosĂ­tĂĄsa
			var sceneSource = sliderFn.find(o.container_wrap).children();	// ezek maguk a slider scene feldolgozandĂł elemei
			var slider;														// generĂĄlt slider (lesz)
			var scenes;														// scene kontĂŠner
			var sceneLength;												// scene-ek szĂĄma
			var	thumbs;														// thumbnailek kontĂŠner
			var current;													// az aktuĂĄlisan kivĂĄlasztott elem
			var looping;													// setInterval vĂĄltozĂłja


			//	AlaplekĂŠpezĂŠs legenerĂĄlĂĄsa
			function init()Â {

				/*
					LĂŠtrehozĂĄs sorrendje:
					1. lĂŠtrehozza a scene containert
					2. lĂŠtrehozza a scene-item-et
					3. klĂłnozza a forrĂĄskĂŠpet a scenĂŠbe
					4. bemozgatja a forrĂĄstartalmat a scenĂŠbe
					5. bemozgatja a forrĂĄskĂŠpet a thumbnailbe
				*/

				slider = $(o.slider.wrap.html).addClass(o.slider.wrap.class);
				thumbs = $(o.slider.thumb.wrap.html).addClass(o.slider.thumb.wrap.class);

//				console.log( $(o.slider.target.selector).length );
//				console.log( slider );

				target.prepend( slider.append(function(){

					//	a scene-eket egy kontĂŠnerben adja vissza
					return $(this).append( $(o.slider.scene.wrap.html).addClass(o.slider.scene.wrap.class).append(function(){

						var scenesArray = [];	// ebbe gyĹąlnek az ĂĄtpakolandĂł scene elemek

						//	feltĂśltĹdik a scenesArray tĂĄblĂĄzat a lĂŠtrehozandĂł elemekkel
						sceneSource.each(function(){
							//	fetch the img_wrap and content_wrap and adds to scene-item
							scenesArray.push($(o.slider.scene.item.html).addClass(o.slider.scene.item.class)
								.append($(this).find(o.img_wrap).clone())												// hozzĂĄadja a klĂłn kĂŠpet
								.append($(this).find(o.content_wrap).clone()).hide());									// hozzĂĄadja a klĂłn szĂśveget
						});

						//	scene-ĂŠk szĂĄma
						sceneLength = scenesArray.length;

						return scenesArray;
					}) );

				}).append(thumbs.append(function(){

						var images = [];	// ebbe gyĹąlnek az ĂĄtpakolandĂł image elemek

						//	feltĂśltĹdik az images tĂĄblĂĄzat a kĂŠpek klĂłnjaival ha be van kapcsolva a thumbnailek megjelenĂ­tĂŠse
						if (o.set.thumbnail.show) {
							sceneSource.each(function(){
								images.push(
									$(o.slider.thumb.item.html).addClass(o.slider.thumb.item.class)
										.append($(this).find(o.img_wrap).clone()										// hozzĂĄadja a klĂłn kĂŠpet
											.on("click.esolr.sliderpro", function(e){
												e.preventDefault();
												setCurrent($(this).parent().index());									// az aktuĂĄlis indexnek megfelelĹ
												loopStop();
											})).css("width", (100 / sceneLength) + "%")
								);
							});
						} else {
							images = "";
						}

						return images;
					}))
				);


				//	a lĂŠtrehozott scene kontĂŠner azonosĂ­tĂĄsa
				scenes = slider.find("." + o.slider.scene.wrap.class);

				//	lapozĂłgombok megjelenĂ­tĂŠse
				if (o.set.navigation.show && sceneLength > 1) {

					slider.append($(o.slider.pager.prev.html).addClass(o.slider.pager.prev.class).on("click.esolr.sliderpro", function(e){
							e.preventDefault();
							loopStop();
							//	a loop miatt mindig + 1, ezĂŠrt a bal gombra nem csinĂĄlna semmi, amit Ă­gy megelĹzhetĂźnk
							if (looping !== undefined) {
								setCurrent(current - 2);
							} else {
								setCurrent(current - 1);
							}
							looping = undefined;

						})).append($(o.slider.pager.next.html).addClass(o.slider.pager.next.class).on("click.esolr.sliderpro", function(e){
							e.preventDefault();
							loopStop();

							//	a loop miatt mindig + 1, ezĂŠrt a jobb gombra kettĹt ugrana, amit Ă­gy megelĹzhetĂźnk
							if (looping !== undefined) {
								setCurrent(current);
							} else {
								setCurrent(current + 1);
							}
							looping = undefined;
						}));
				}

				//	todo beĂŠpĂ­teni
				//	play/pause button
				if (o.set.pause.show) {

					var pauseButton = $(o.slider.pause.html).addClass(o.slider.pause.class).on("click.esolr.sliderpro", function(e){
						e.preventDefault();
						loopStop();
					});

					var playButton = $(o.slider.play.html).addClass(o.slider.play.class).on("click.esolr.sliderpro", function(e){
						e.preventDefault();
						loopStart();
					});

//					slider.append( pauseButton );

//					if (o.set.navigation.show) {
//						slider.find("." + o.slider.pager.prev.class).after( pauseButton );
//					}
				}

				//	forrĂĄs portlet elrejtĂŠse
				if (!o.set.source.show) {
//					sourcePortlet.remove();
					sceneSource.hide();
				}

//				console.log(o.set.current);

				//	MĹąkĂśdĂŠs indĂ­tĂĄsa a paramĂŠtereknek megfelelĹen.
				//	Ha a loop be van kapcsolva, akkor beĂĄllĂ­tja a kezdĹt ĂŠs indĂ­tja a loopot
				if (o.set.loop.status) {
					setCurrent(o.set.current);
					loopStart();
				} else {
					setCurrent(o.set.current);
				}
			}


			//	BeĂĄllĂ­tja az aktuĂĄlis ĂĄllapotot
			function setCurrent(number) {

				//	az aktuĂĄlis ĂĄllapot beĂĄllĂ­tĂĄsa lekezelve a tĂşlcsordulĂĄsokat is
				switch (true) {
					case (number == undefined):
						current = 0;
						break;
					case (number < 0):
						current = sceneLength - 1;
						break;
					case (0 <= number && number < sceneLength):
						current = number;
						break;
					case (sceneLength <= number):
						current = 0;
						break;
				}

				//	megfelelĹ slide beĂĄllĂ­tĂĄsa
				scenes.children().removeClass(o.currentClass).eq(current).addClass(o.currentClass);

				//	megfelelĹ thumbnail beĂĄllĂ­tĂĄsa
				thumbs.children().removeClass(o.currentClass).eq(current).addClass(o.currentClass);

				//	megfelelĹ thumbnail beĂĄllĂ­tĂĄsa
				setCurrentThumbnail(number);
//				sceneSource.removeClass(o.currentClass).eq(current).addClass(o.currentClass);

				switch (o.set.effect.type) {
					case "none":
						scenes.children().hide().eq(current).show();
						break;
					case "dissolve":
						scenes.children().fadeOut(o.set.effect.length).eq(current).fadeIn(o.set.effect.length);
						break;
					case "slide":
						//	todo megcsinĂĄlni slide-olĂłsra
						break;
					case "class":
						//	todo megcsinĂĄlni class cserĂŠlgetĹsre
						break;
				}

				//	ha responsive image is van benne
				$(window).trigger("resize.esolr.responsive-img");
			}

			function setCurrentThumbnail(current) {
				//	megfelelĹ thumbnail beĂĄllĂ­tĂĄsa
				sceneSource.removeClass(o.currentClass).eq(current).addClass(o.currentClass);
			}

			function loopStart() {

				if (sceneLength == 1) { return; }		// ha csak egy elem van ne indĂ­tson loopot

				looping = setInterval(function(){
					current++;
					setCurrent(current);
				}, o.set.loop.length);
			}

			function loopStop() {
				if (sceneLength == 1) { return; }		// ha csak egy elem van ne stoppoljon loopot â ami nincs
				clearInterval(looping);
			}

			init();

			//	csak akkor jelennek meg a vezĂŠrlĹk, ha tĂśbb lapozhatĂł elem is van

		});
	};

	$.fn.esSliderProOld.defaultOptions = {
		dom_wrap:			"[data-es-fn='sliderpro']",
		portlet_wrap:		".portlet",
		container_wrap:		".portlet-content",
		img_wrap:			".entry-featured",
		content_wrap:		".entry-content",

		currentClass:		"current",	// van kĂźlĂśnbsĂŠg?

		set: {
			current:		0,
			loop: {
				label:		"Looping",
				status:		true,
				length:		3000
			},
			thumbnail: {
				label:		"Thumbnails",
				show:		false,
				max:		undefined
			},
			counter: {
				label:		"Counter",
				show:		false			// mĂŠg inaktĂ­v
			},
			timer: {
				label:		"Timer visibility",
				show:		false			// mĂŠg inaktĂ­v
			},
			effect:	{
				label:		"Slider effect",
				type:		"none",			// none, dissolve, slide, class
				length:		2000			// length in ms
			},
			navigation: {
				label:		"Navigation elements",
				show:		true
			},
			pause: {
				label:		"Play/Pause button",
				show:		false			// mĂŠg inaktĂ­v
			},
			source: {
				show:		false
			}
		},

		slider: {
			wrap: {
				html:		"<div></div>",
				class:		"portlet slider",
				attr:		""
			},
			target: {
				selector:	undefined
			},
			scene: {
				wrap: {
					html:	"<div></div>",
					class:	"slider-scene",
					attr:	""
				},
				item: {
					html:	"<div></div>",
					class:	"slider-scene-item",
					attr:	""
				}
			},
			pager: {
				prev: {
					html:	"<a href='#'>âš</a>",
					class:	"slider-pager slider-pager-prev",
					attr:		""
				},
				next: {
					html:	"<a href='#'>âş</a> ",
					class:	"slider-pager slider-pager-next",
					attr:		""
				}
			},
			counter: {
				html:		"<ul></ul>",
				class:		"slider-counter",
				attr:		"",
				item: {
					html:	"<li></li>",
					class:	"slider-counter-item",
					attr:		""
				}
			},
			thumb: {
				wrap: {
					html:	"<div></div>",
					class:	"slider-thumb",
					attr:	""
				},
				item: {
					html:	"<div></div>",
					class:	"slider-thumb-item",
					attr:	""
				}
			},
			timer: {
				html:		"<div></div>",
				class:		"slider-timer",
				attr:		"",
				progress: {
					html:	"<div></div>",
					class:	"slider-timer-progress",
					attr:		""
				}
			},
			play: {
				html:		"<div>play</div>",
				class:		"slider-playpause slider-play",
				attr:		""
			},
			pause: {
				html:		"<div>pause</div>",
				class:		"slider-playpause slider-pause",
				attr:		""
			}
		}
	};

} (jQuery));;/*
	Sticky header
*/



(function( $ ) {

	$.fn.esStickyHeader = function ( options ) {

		var defaults = {
			fixed: {
				css: {
					position:	"fixed",
					width:		"100%",
					top: 0,
					left: 0,
					"z-index":	99999
				},
				class: ""				// when scroll even is triggered these classes will be added for the time of scrolling (e.g. .has-shadow etc.)
			},
			blank: {
				html: "<div></div>",
				css: {
					display: "block"
				}
			},
			start: 0					// ennĂŠl az y scrolltop koordinĂĄtĂĄnĂĄl aktivĂĄlĂłdik, addig simĂĄn gĂśrget
		};

		var o = $.extend(true, {}, defaults, options);

		return this.each(function() {

			var fixedItem = $(this);
			var _height = fixedItem.height();
			var _is_blank = false;
			var _top;

			$(window).on("scroll", function(){
				if (!_is_blank && $(window).scrollTop() > o.start) {
					fixedItem.after(o.blank.html).next().css(o.blank.css).height(fixedItem.height());
					fixedItem.css(o.fixed.css).toggleClass(o.fixed.class);
					_top = fixedItem.next().offset().top;
					_is_blank = true;
				} else {
					if ($(window).scrollTop() <= o.start && _is_blank) {
						fixedItem.next().remove();
						fixedItem.css("position", "static").toggleClass(o.fixed.class);
						_top = undefined;
						_is_blank = false;
					}
				}
			});

			//	ellenĹrzi, az ĂĄtmĂŠretezĂŠs vĂĄltozta-e a magassĂĄgĂĄn
			$(window).on("resize", function(){
				_height = fixedItem.height();
			});
		});
	};
} (jQuery));;/*	Example

	<a href="#" class="js-switch" data-switch-target=".mobile">Toggle mobile menu</a>
	...
	<nav class="mobile">
		<ul>
			<li>menu1</li>
			<li>menu2</li>
			<li>menu3</li>
		</ul>
	</nav>
*/


(function ( $ ) {

	$.fn.esSwitch = function ( options ) {

		var defaults = {
			dom_wrap:	"[data-switch-target]",
			targetAttr:	"data-switch-target"
		};

		var o = $.extend(true, {}, defaults, options);
		var wrap = this;

		//	if there is no wrap added at fn call use default
		if (this.length === 0) {
			wrap = $(o.dom_wrap);
		}

		return wrap.each( function () {

			var menuButton = $(this);
			var targetClass = menuButton.attr(o.targetAttr);

			menuButton.on("click.esolr.esswitch", function( e ) {

				e.preventDefault();

				$(targetClass).each( function() {

					var toggleItem = $(this);

					if (toggleItem.is(":hidden") ) {
						toggleItem.show();
					} else {
						toggleItem.hide();
					}
				});
			});
		});
	};

} (jQuery));;/*
	FĂźles plugin

	KĂśvetelmĂŠnyek:
	A fĂźlek egy âkontĂŠnerbenâ kell legyenek. Pl.: ul > li; div > a; vagy akĂĄr span > span
	A fĂźlekhez tartozĂł panelek is egy kontĂŠnerben kell legyenek. Pl.: ul > li; div > div; span > span etc.
	A tartalom kontĂŠner a fĂźl kontĂŠnerrel egy szinten kell legyen vagy alatta bĂĄrhol.
	A fĂźl- ĂŠs a tartalom kontĂŠner nem kell, hogy kĂśvessĂŠk egymĂĄst.
	Plugin hĂ­vĂĄsĂĄnĂĄl a fĂźl kontĂŠnerĂŠt kell azonosĂ­tani.

	SzĂźksĂŠges class-ok
	* A fĂźl kontĂŠnernek nem kell a plugon szempontjĂĄbĂłl, lehet akĂĄr pseudo class de sima class vagy id is.
	* Kell egy aktĂ­v fĂźlet jelzĹ class,
	* ami alapbĂłl .selected
	* Kell egy tartalom kontĂŠnert azonosĂ­tĂł class, hogy bĂĄrhol lehessenek egymĂĄshoz kĂŠpest,
	* ami alapbĂłl .tab-panels
*
* */

//	TODO automatikusan vĂĄltakozĂł fĂźleket belĹni
//	TODO url hivatkozĂĄst is bekĂśtni, hogy adott fĂźl tartalmĂĄra is hivatkozhassunk
//	TODO esemĂŠnyeket lĂŠtrehozni: tab megjelenĂ­tĂŠse, tab elhagyĂĄsa


(function ( $ ) {

	$.fn.esTab = function( options ) {

		var defaults = {
			dom_wrap:			".tabs",
			selectedClass:		"selected",
			container:			".tab-panels",
			disabledClass:		".disabled",
			remotePanelAttr:	"data-tab-panels",
			animating:			false,
			looping:			false,
			setUniqueID:		false,

			animate: {
				type:			"none"		// [none, fade]
			},

			loop: {
				timer:			3000	// ms
			},
			event: {
				beforeInit:		function () {},
				afterInit:		function () {},
				beforeSelect:	function () {},
				afterSelect:	function () {}
			}
		};

		var o = $.extend(true, {}, defaults, options),
			wrap = this;

		//	if there is no wrap added at fn call use default
		if (this.length === 0) {
			wrap = $(o.dom_wrap);
		}

		o.event.beforeInit(o, wrap);

		return wrap.each( function () {

			// belsĹ vĂĄltozĂłk kĂźlĂśn gyĹąjtve kĂśnnyĂ­tett esemĂŠny ĂĄtadĂĄshoz is
			var inner = {
				o: o,
				tab: undefined,
				tabs: $(this),
				tabPanels: $($(this).attr(o.remotePanelAttr)),
				containerHasId: String($(this).attr(o.remotePanelAttr))[0] == "#" ? true : false
			};

			//	Ha nincs default ĂŠrtĂŠk, az elsĹ fĂźlet ĂĄllĂ­tja be
			if (inner.tabs.children("." + o.selectedClass).length == 0) {
				inner.tabs.children().eq(0).addClass(o.selectedClass);
			}

			// ha separated, akkor nem relatĂ­v, hanem abszolĂşt mĂłdon keresi meg a containert
			if (inner.containerHasId) {
				// abszolĂşt
				inner.tabPanels.children().hide()
					.eq( inner.tabs.children( "." + o.selectedClass ).index() ).show();
			}
			else {
				// relatĂ­v
				inner.tabs.parent()
					.find(o.container).children().hide()
					.eq( inner.tabs.children( "." + o.selectedClass ).index() ).show();
			}

			o.event.afterInit(inner);

			//	if button not disabled click event will be binded
			$(this).children().not(o.disabledClass).on("click.esolr.tab", function (e) {

				e.preventDefault();
				inner.tab = $(this);

				o.event.beforeSelect(inner);

				if (inner.containerHasId) {
					// abszolĂşt
					inner.tab.siblings().removeClass( o.selectedClass )
						.end().addClass( o.selectedClass );
					inner.tabPanels.children().hide()
						.siblings().eq( inner.tab.index() ).show();
				} else {
					// relatĂ­v
					inner.tab.siblings().removeClass( o.selectedClass )
						.end().addClass( o.selectedClass )
						.parent().parent().find(o.container).children().hide()
						.siblings().eq( inner.tab.index() ).show();
				}

				o.event.afterSelect(inner);
			});
		});
	};
} (jQuery));

;/*
	@name:		Class toggle with multiple classes
	@version:	1.0

	Example

	toggle this:
	<div class="container">Search</div>

	with this:
	<a href="#" data-toggle-target=".container" data-toggle-class=".open">Toggle</a> â [data-switch-target=".container"][data-switch-class=".open"]<br/>

	using this:
	$("[data-toggle-target]").esToggle({});

	@todos
			todo a targetet data-jquery-target-tel kiegĂŠszĂ­teni
*/



(function ( $ ) {

	$.fn.esToggle = function ( options ) {

		var defaults = {
			dom_wrap:		"[data-toggle-target]",
			targetClass:	"data-toggle-target",
			toggledClass:	"data-toggle-class"
		};

		var o = $.extend(true, defaults, options);
		var wrap = this;

		//	if there is no wrap added at fn call use default
		if (this.length === 0) {
			wrap = $(o.dom_wrap);
		}

		// Removes selector prefix (. and #) if exists.
		function r( selector ) {
			var replaced = selector.replace(/\./g, "").replace(/\#/, "");
			return replaced;
		}

		return wrap.each( function () {

			$(this).on("click.esolr.estoggle", function( e ) {

				e.preventDefault();
				var sourceButton = $(this);

				$( sourceButton.attr(o.targetClass) ).each( function() {
					$(this).toggleClass(r(sourceButton.attr(o.toggledClass)));
				});
			});
		});
	};

} (jQuery));;/*
	@desc		Vertical align: middle
	@ajax
	@tested

	todo		kapcsolhatĂłvĂĄ tenni, hogy akkor is igazĂ­tson kĂśzĂŠpre, ha a szĂźlĹ mĂĄr kisebb mint az igazĂ­tandĂł elem
*/

/*
	Research
*/


/*
	A data-valign-middle elemet fĂźggĹlegesen kĂśzĂŠpre igazĂ­tja a kontĂŠnerĂŠben
	ha a fenti paramĂŠternek egy mĂŠrtkegysĂŠg nĂŠlkĂźli szĂĄmot adok meg,
	az adott kĂŠpett annyi pixellel tolja fel vagy le a kĂśzĂŠpponthoz kĂŠpest

	Example
	<div data-window-height=".except-these-items" data-window-height-min=".content-shouldnt-shorter-than-this">
		<div class=".content-shouldnt-shorter-than-this">...</div>
	</div>
*/

(function( $ ) {

	$.fn.esValignMiddle = function( options ) {

		var defaults = {
			dom_wrap: "[data-valign-middle]",
			overflow: "[data-valign-overflow]"
		};

		var o = $.fn.extend(true, {}, defaults, options);
		var wrap = this;

		if (this.length === 0) {
			wrap = $(o.dom_wrap);
		}

		//	remove attribute square brackets
		function ra( selector ) {
			var replaced = selector.replace(/\[/g, "").replace(/\]/, "");
			return replaced;
		}

		return wrap.each(function(){

			var item = $(this);

			$(window).on("resize.esolr.esvalignmiddle", function(){
				if (item.parent().height() - item.outerHeight() > 0) {
					item.css("top", (item.parent().height() - item.outerHeight()) / 2 + Number(item.attr(ra(o.dom_wrap))));
				}
			});

			$(window).trigger("resize.esolr.esvalignmiddle");
		});
	};

//	$(document).on("ready.esolr.esvalignmiddle", function(){
//		$.fn.esValignMiddle();
//	});

} (jQuery));;/*
	Video loader

	A videĂł tartalmaknĂĄl ki lehet vĂĄlasztani, hogy mi tĂśrtĂŠnjen:
	1. a videĂł beĂĄgyazva jelenjen meg,
	2. a videĂł teasere jelenjen meg, majd rĂĄkattintva a videĂł maga
	3. a videĂł modal vindow-ban jelenik meg

	Az alĂĄbbi pici script lecserĂŠl egy teaser kĂŠpet egy videĂł beĂĄgyazĂĄsra.
	ElĹnyben rĂŠszesĂ­tett formĂĄtumok: vimeo, youtube, indexvideo

 	todo	lekĂłdolni
*/



(function ( $ ) {

	$.fn.esVideoLoader = function( options ) {

		var defaults = {
			dom_wrap:	"data-es-videoload"
		};

		var o = $.extend(true, {}, defaults, options);
		var wrap = this;

		//	if there is no wrap added at fn call use default
		if (this.length === 0) {
			wrap = $(o.dom_wrap);
		}

		return wrap.each( function () {


		});
	};

	//	to apply on ajax loaded content
//	$(document).on("ready.esolr.tab ajaxComplete.esolr.tab", function(){
//		$.fn.esVideoLoader();
//	});

} (jQuery));;//
//	Set a "manual" resizeend event which is triggered after window resize event ends with 250ms default delay.
//	As a parameter the delay value can me modified.
//
//	$.fn.esEventResizeend(); or
//

(function( $ ){

	$.fn.esEventResizeend = function(delay) {

		var	timer = window.setTimeout(function(){}, 0),
			defaultEventName = "resizeend",
			defaultDelay = 250;

		$(window).on('resize', function() {
			window.clearTimeout(timer);
			timer = window.setTimeout(function() {
				$(window).trigger(defaultEventName);
			}, delay || defaultDelay);
		});
	}
} (jQuery));;//
//	Set a "manual" scrollend event which is triggered after window scroll event ends with 250ms default delay.
//	As a parameter the delay value can me modified.
//
//	$.fn.esEventScrollend();
//
//	todo	lekezelni a mac tĂşlcsodrulĂĄsĂĄt is

(function( $ ){

	// obsolite
	$.fn.esEventScrollend = function(delay) {

		var	timer = window.setTimeout(function(){}, 0),
			defaultEventName = "scrollend",
			defaultDelay = 250;

		$(window).on('scroll', function() {
			window.clearTimeout(timer);
			timer = window.setTimeout(function() {
				$(window).trigger(defaultEventName);
			}, delay || defaultDelay);
		});
	};

	// new event handler
	$.fn.esEventScroll = function( options ) {

		defaultOptions = {
			selector:	"window",
			scrollEnd:	"scrollend",
			scrollDown:	"scrolldown",
			scrollUp:	"scrollup",
			delay: 		250,
			overscroll:	false					// bekĂśtni
		};

		var o = $.extend(true, {}, defaultOptions, options),
			wrap = this[0] ? $(this) : $(o.selector);

		return wrap.each(function () {

			var	item = $(this),
				current = item.scrollTop(),		// aktuĂĄlis scroll ĂĄllapot
				prev = current,
				timer = window.setTimeout(function(){}, 0);					// elĹzĹ scroll ĂĄllapot

			// lekĂŠrdezi az aktuĂĄlsi scrollpozĂ­ciĂłt ĂŠs ennek megfelelĹen elsĂźti az esemĂŠnyeket
			function setScroll() {
				current = item.scrollTop();
				if (current > prev) {
					item.trigger(o.scrollDown);
				} else {
					item.trigger(o.scrollUp)
				}
				prev = current;
			}

			item.on('scroll', function() {
				setScroll();					// beĂĄllĂ­tja a scrollozĂĄs irĂĄnyĂĄt
				// scrollend esemĂŠny figyelĂŠse
				window.clearTimeout(timer);
				timer = window.setTimeout(function() {
					item.trigger(o.scrollEnd);
				}, o.delay);
			});

			setScroll();
		});
	}
} (jQuery));;
//
//	todo megadni, hogy mihez kĂŠpes ĂĄllĂ­tsa be magĂĄt
//


(function ( $ ) {

	$.fn.esFluidHeight = function ( options ) {

		var o = $.extend(true, {}, $.fn.esFluidHeight.defaultOptions, options),
			wrap = this[0] ? $(this) : $(o.dom.selector);

		wrap.each(function () {

			var item = $(this),
				itemParent = item.parent();

			function setHeight() {

				// visszaĂĄllĂ­tĂĄs alapra, hogy mĂŠretcsĂśkkenĂŠskor ne Ăśnmaga feszĂ­tse ki a parent-et
				item.outerHeight("auto");

				//	calculating heights doing care of margins
				var itemMargin = Number(item.css("margin-top").replace("px","")) + Number(item.css("margin-bottom").replace("px","")),
//					itemPadding = Number(item.css("padding-top").replace("px","")) + Number(item.css("padding-bottom").replace("px","")),
					parentHeight = itemParent.innerHeight();

				//	if parent is higher then current item
//				if (item.outerHeight() < parentHeight - itemMargin) {
//					item.outerHeight(parentHeight - itemMargin);
//					return true;
//				}

				item.outerHeight(parentHeight - itemMargin);

				return false;
			}

			setHeight();

			$(window).on("resize.esolr.fluidheight", function () {
				setHeight();
			});
		});
	};


//	--------------------------------------------------------------------------------------------------------------------
//	Default values

	$.fn.esFluidHeight.defaultOptions = {
		dom: {
			selector:		".js-fluid-height"
		}
	};
} (jQuery));;//
//	Sticky footer
//
//	Add a {class:"..."} class as parameter to footer if content doesn't fit the window,
//	or âif class is not setâ a default sticky setting will be attached to the footer.
//
//	Usage:
//	$.fn.esStickyFooter();
//	or
//	$(âfooterâ).esStickyFooter();
//	or
//	$.fn.esStickyFooter({selector: "footer"});
//	or
//	$(âfooterâ).esStickyFooter({class: âstickyâ});
//



(function ( $ ) {

	$.fn.esStickyFooter = function ( options ) {

		var o = $.extend(true, {}, $.fn.esStickyFooter.defaultOptions, options),
			wrap = this[0] ? $(this) : $(o.selector);

		return wrap.each(function(){

			var footer = $(this),
				content = footer.prev(),
				contentBottom,
				footerHeight,
				winHeight;

			function setSticky() {
				winHeight = $(window).height();
				contentBottom = content.position().top + content.outerHeight();
				footerHeight = footer.outerHeight();

				if ( winHeight >= (contentBottom + footerHeight) ) {
					if (o.class !== undefined) {
						footer.addClass(o.class);
					} else {
						footer.attr("style", o.style);
					}
				} else {
					if (o.class !== undefined) {
						footer.removeClass(o.class);
					} else {
						footer.removeAttr("style");
					}
				}
			}

			$(window).on("resize.esolr.stickyfooter", function () {
				setSticky();
			});

			setSticky();
		});
	};

	$.fn.esStickyFooter.defaultOptions = {
		selector: ".js-footer-sticky",								//	default selector
		class: undefined,											//	attached at sticky state
		style: "position: fixed; width: 100%; bottom: 0; left: 0;"	//	if class added this css is ignored
	};

} (jQuery));
;
//
//	Gallery module
//
//	todo legyen responsive kĂŠpmĂŠretek betĂśltĂŠsĂŠben is
/*

1. azonosĂ­tani a kĂŠplinkeket
2. rel alapjĂĄn meghatĂĄrozni, hogy egy kĂŠp vagy galĂŠriĂĄkba sorolhatĂł
3. megjelenĂ­tĂŠs paramĂŠtereit lekĂŠrdezni
4. megjelenĂ­tĂŠs

http://stackoverflow.com/questions/1310378/determining-image-file-size-dimensions-via-javascript

*/


(function ( $ ) {

	$.fn.gallery = function ( options ) {

		var o = $.extend(true, {}, $.fn.gallery.defaultOptions, options),
			wrap = this[0] ? $(this) : $(o.selector.default),
			galleries = [];		// kĂŠpcsoportok nevĂŠnek gyĹąjtĹje [rel="csoportnĂŠv"]

		$.fn.gallery.single(wrap.not("[rel]"), o);			// csoportazonosĂ­tĂł nĂŠlkĂźli kĂŠpek
		$.fn.gallery.single(wrap.filter("[rel='']"), o);	// Ăźres csoportazonosĂ­tĂłval rendelkezĹ kĂŠpek

		wrap.filter("[rel]").each(function () {
			var image = $(this);
			// ha a csoport mĂŠg nem lĂŠtezett a gyĹąjtĹben, lĂŠtrejĂśn neki
			if (image.attr("rel") !== "" && galleries.indexOf(image.attr("rel")) < 0) {
				galleries.push(image.attr("rel"));
				$.fn.gallery.group(wrap.filter("[rel='" + galleries.slice(-1)[0] + "']"), o);
			}
		});

		return wrap;
	};


//	egy kĂŠp megjelenĂ­tĂŠse ----------------------------------------------------------------------------------------------
	$.fn.gallery.single = function ( singles, o ) {
		return;
	};


//	kĂŠpcsoport megjelenĂ­tĂŠse -------------------------------------------------------------------------------------------
	$.fn.gallery.group = function ( group, o ) {

		var modal = $(o.html.modal),
			modalHeader = modal.find("." + o.css.modalHeader),
			modalBody = modal.find("." + o.css.modalBody),
			modalFooter = modal.find("." + o.css.modalFooter),
			imgGroup = $(o.html.imgGroup),
			thumbGroup = $(o.html.thumbGroup),
			prev = $(o.html.prev),
			next = $(o.html.next),
			close = $(o.html.close),
			download = $(o.html.download),
			dl = [],									// ebben tĂĄrolĂłdnak el a letĂśltĂŠsek linkjei
			galleryTitle = $(o.html.galleryTitle),
			stacks,										// ebbe kerĂźlnek a legenerĂĄlt stackek a lapozĂĄs kĂśvetĂŠsĂŠhez
			thumbStacks,								// ebbe kerĂźlnek a legenerĂĄlt thumbStackek a lapozĂĄs kĂśvetĂŠsĂŠhez
			current = 0,
			previous = 0,
			direction = true,							// false|back|forward â lapozĂĄs itĂĄnya (false cssak indulĂĄsnĂĄl)
			$w = $(window),
			body = $("body");


//		Function for checking whether a file exits
		function URLExists(url) {
			var http = new XMLHttpRequest();
			http.open('HEAD', url, false);
			http.send();
			// return http.status != 404;		// true|false â 404-et vizsgĂĄl
			return http.status == 200;		// true|false - sikeres betĂśltĂŠst vizsgĂĄl
		}

//		Modal legenerĂĄlĂĄsa
		function generateModal() {
			var stackCounter = 0,	// stack szĂĄmlĂĄlĂł
				stack = [],			// stack gyĹąjtĹ, ami szĂĄmlĂĄlĂł nullĂĄzĂĄsa elĹtt tĂĄrolĂĄsra kerĂźl
				thumbStack = [];	// stack gyĹąjtĹ thumbnaileknek

			// ha Ăşjra indĂ­tjuk a galĂŠriĂĄt, akkor az elejĂŠtĹl induljon
			previous = 0;
			current = 0;

			// vĂŠgigmegy a csoport elemein ĂŠs szĂŠtszortĂ­rozza Ĺket coverbe ĂŠs stack-ekbe
			for (var i = 0; i < group.length; i++) {

				// ha lĂŠtezik a kĂŠpfĂĄjl
				if (URLExists(group.eq(i).attr("href"))) {

					// todo ellenĹrizni a stack ĂŠs cover viselkedĂŠst ha csak 1â2 elem van

					/*var imm = new Image(), imgWidth, imgHeight;
					imm.onload = function() {
						imgWidth = this.width;
						imgHeight = this.height;
					};
					imm.src = group.eq(i).attr("href");*/

					var img = $("<img />", { src: group.eq(i).attr("href") }).addClass(o.css.img),									// img lĂŠtrehozĂĄsa href alapjĂĄn
						imgFrame = $(o.html.imgFrame).append(img),																	// img behelyezĂŠse egy keretbe
						thumb = o.thumbnail.show ? $("<img />", { src: group.eq(i).attr("href") }).addClass(o.css.thumb) : false,	// thumb lĂŠtrehozĂĄsa href alapjĂĄn
						thumbFrame = o.thumbnail.show ? $(o.html.thumbFrame).append(thumb) : false;									// thumb behelyezĂŠse egy keretbe

					// ha a stack megtelt hozzĂĄadja a csoporthoz ĂŠs nullĂĄzza a szĂĄmlĂĄlĂłt ĂŠs a gyĹąjtĹt
					if (stackCounter >= o.stack) {
						imgGroup.append(stack.attr("data-items", stack.children().length));
						stack = [];
						if (o.thumbnail.show) {
							thumbGroup.append(thumbStack);
							thumbStack = [];
						}
						stackCounter = 0;
					}

					// ha a szĂĄmlĂĄlĂł nulla, azaz vagy az elejĂŠn vagyunk vagy elĹzĹ stack zĂĄrĂĄsa utĂĄn, akkor nyitunk egy Ăşj stacket
					if (stackCounter == 0) {
						stack = $(o.html.imgStack);
						if (o.thumbnail.show) {
							thumbStack = $(o.html.thumbStack);
						}
					}

					// ha mĂŠg nem telt meg a stack
					if (stackCounter++ < o.stack) {
						stack.append(imgFrame.attr("data-width", function () {
							// hozzĂĄrendeli, hogy a stack hanyad rĂŠszĂŠt foglalja el. Ha cover, akkor 1of1
							if (i == 0 && o.cover) {
								return "1of1";
							}
							// ha kevesebb elem van hĂĄtra mint az o.stack
							if (group.length - i < o.stack) {
								return "1of" + (stackCounter + group.length - i - 1);
							}
							return "1of" + o.stack;
						}));
						if (o.thumbnail.show) {
							thumbStack.append(thumbFrame);
						}
					}

					// ha nem telt meg a stack, de mĂĄr elĂŠrtĂźnk az utolsĂł kĂŠphez, akkor zĂĄrjuk a stack-et
					if (stackCounter < o.stack && i == group.length - 1) {
						imgGroup.append(stack.attr("data-items", stack.children().length));
						stack = [];
						if (o.thumbnail.show) {
							thumbGroup.append(thumbStack);
							thumbStack = [];
						}
						stackCounter = 0;
					}

					// ha az elsĹ elemen ĂĄllok ĂŠs van cover, akkor zĂĄrjuk a stack-et ĂŠs eltĂĄroljuk
					if (i == 0 && o.cover) {
						imgGroup.append(stack.attr("data-items", stack.children().length).addClass(o.css.cover));	// eltĂĄrolja hozzĂĄadva a cover classt
						stack = [];
						if (o.thumbnail.show) {
							thumbGroup.append(thumbStack);	// eltĂĄrolja hozzĂĄadva a cover classt
							thumbStack = [];
						}
						stackCounter = 0;
					}

					// letĂśtĂŠs linkek eltĂĄrolĂĄsa
					if (o.download) {
						dl.push( group.eq(i).is(o.selector.download) ? group.eq(i).attr(o.selector.download.replace("[","").replace("]","")) : "" )
					}
				}
			}

			stacks = imgGroup.children();			// shorthand kĂŠsĹbbi feldolgozĂĄshoz
			thumbStacks = thumbGroup.children();	// shorthand kĂŠsĹbbi feldolgozĂĄshoz

			// zoom kezelĂŠse
			stacks.on("click", function () {
				zooming($(this).index());
			});

			// a thumbnailre kattintva adott stackre ugrik
			thumbStacks.on("click", function (e) {
				e.preventDefault();
				if (previous < current) {
					direction = false
				} else {
					direction = true
				}
				previous = current;
				showCurrent($(this).index());
			});

			// modal megkapja a kĂŠpeket
			modalBody.append(imgGroup);

			// ha van thumbnail, akkor az is a helyĂŠre kerĂźl
			if (o.thumbnail.show) {
				modalBody.append(thumbGroup);
				stacks.css("padding-bottom", (parseInt(o.thumbnail.paddingTop) + parseInt(o.thumbnail.height)));		// padding bottom
				thumbStacks.find("img").css("height", o.thumbnail.height);
			}

			// navigĂĄciĂłs elemek elhelyezĂŠse
			modalFooter.append(prev, next, close, download);

			// modal felhelyezĂŠse a DOM-ra
			if (o.id !== false) {
				body.append(modal.attr("id", o.id));
			} else {
				body.append(modal);
			}

			modal.trigger("gallerygenerated");
		}

//		Zoom kezelĂŠse
		function zooming(n) {
			//console.log(n);
			/*if (o.zoom) {
				var s = $(this),
					zoomStatus = false;
				s.css("cursor", "move").on("click", function () {
					if (zoomStatus) { // zoom kikapcsol
						thumbGroup.fadeIn();
						$(this).find("img").css({
							width: "auto",
							height: "100%"
						});
						zoomStatus = false;
					} else { // zoom bekapcsol
						thumbGroup.fadeOut();
						$(this).find("img").css({
							width: "100%",
							height: "auto"
						});
						zoomStatus = true;
					}
				});
			}*/
		}

//		modal tĂśrlĂŠse a DOM-bĂłl
		function removeModal() {
			modal.trigger("gallerybeforedismiss");
			modal.fadeOut(200, function () {
				modal.trigger("gallerydismiss");
				modal.off().remove();
			});
		}

//		modal megjelenĂ­tĂŠse
		function showModal() {

			// billentyĹązet figyelĂŠs ha engedĂŠlyezve van
			if (o.keyboard) {
				$w.off("keydown.gallery").on("keydown.gallery", function (e) {
					// esc
					if (e.keyCode == 27) { removeModal(); }
					if ([37, 38, 33].indexOf(e.keyCode) >= 0) { showPrev(); }	// bal, fel, pgup
					if ([39, 40, 34].indexOf(e.keyCode) >= 0) { showNext(); }	// jobb, le, pgdown
					if ([36].indexOf(e.keyCode) >= 0) { showFirst(); }			// home
					if ([35].indexOf(e.keyCode) >= 0) { showLast(); }			// end
				});
			}

			// aktuĂĄlis stack kĂŠpeinek mĂŠretezĂŠse
			$w.off("resize.gallery").on("resize.gallery", function () {
				setImgSize(stacks.eq(current), thumbStacks.eq(current));
			});

			// navigĂĄciĂłs elemek
			prev.off().on("click", function (e) {
				e.preventDefault();
				showPrev();
			});
			next.off().on("click", function (e) {
				e.preventDefault();
				showNext();
			});
			close.off().on("click", function (e) {
				e.preventDefault();
				removeModal();
			});

			modal.trigger("gallerybeforeopen");

			// modal megjelenĂ­tĂŠse
			modal.fadeIn(200);
			modal.trigger("galleryopen");
		}

//		modal elrejtĂŠse
		function hideModal() {
			modal.trigger("gallerybeforeclose");
			modal.fadeOut(200);
			modal.trigger("galleryclose");
		}

//		galĂŠria elemen valĂł kattintĂĄsra megjelenĂ­ti a galĂŠriĂĄt
		group.on("click", function (e) {
			e.preventDefault();
			generateModal();
			showModal();
			showCurrent(o.start);
		});

//		ElĹzĹ stack
		function showPrev() {
			direction = false;
			previous = current;
			showCurrent(--current);
		}

//		KĂśvetkezĹ stack
		function showNext() {
			direction = true;
			previous = current;
			showCurrent(++current);
		}

//		ElsĹ stackre ugrĂĄs
		function showFirst() {
			direction = false;
			previous = current;
			showCurrent(0);
		}

//		UtolsĂł stackre ugrĂĄs
		function showLast() {
			direction = true;
			previous = current;
			showCurrent(stacks.length - 1);
		}

//		KĂŠpmĂŠret beĂĄllĂ­tĂĄsa
		function setImgSize(stck, thmb) {
			var stckImg = stck.find("." + o.css.img),
				thmbImg = thmb.find("." + o.css.thumb),
				ln = stckImg.length;
			for (var i = 0; i < ln; i++) {
				var imgRatio = stckImg.eq(i).width() / stckImg.eq(i).height(),						// kĂŠparĂĄny
					frameRatio = stckImg.eq(i).parent().width() / stckImg.eq(i).parent().height(),	// keret arĂĄny
					thumbImgRatio = thmbImg.eq(i).width() / thmbImg.eq(i).height();					// thumbnail kĂŠparĂĄny referenciakĂŠnt
				if (frameRatio > thumbImgRatio) {
					stckImg.eq(i).addClass(o.css.reverseRatio);
				} else {
					stckImg.eq(i).removeClass(o.css.reverseRatio);
				}

				// fĂźggĹleges igazĂ­tĂĄs
				if (stckImg.eq(i).height() < stckImg.eq(i).parent().height()) {
					stckImg.eq(i).css("margin-top", Math.round( (stckImg.eq(i).parent().height() - stckImg.eq(i).height()) / 2 ));
				}
			}
		}

//		KĂŠpernyĹn tĂşllĂłgĂł current thumbnail kĂŠpernyĹre hĂşzĂĄsa
		function positionCurrentThumb(n) {
			if ($w.width() < thumbStacks.eq(n).offset().left + thumbStacks.eq(n).innerWidth()) {
				var overflow = thumbStacks.eq(n).offset().left + thumbStacks.eq(n).innerWidth() - $w.width();
				thumbStacks.eq(0).animate({
					marginLeft: "-=" + (overflow + 15)
				}, o.transition.duration, "linear");
			}
			if (thumbStacks.eq(n).offset().left < 0) {
				var overflow = 0 - thumbStacks.eq(n).offset().left;
				thumbStacks.eq(0).animate({
					marginLeft: "+=" + (overflow + 15)
				}, o.transition.duration, "linear");
			}
		}

//		AktuĂĄlis elem beĂĄllĂ­tĂĄse effecttel, thumbnail kivĂĄlasztĹąssal ĂŠs letĂśltĂŠs linkkel
		function showCurrent(c) {

			if (c < 0) { current = stacks.length - 1; }		// ha tĂşl alacsony, a vĂŠgĂŠre âcsordulâ
			else if (c >= stacks.length) { current = 0; }	// ha tĂşl maga, az elejĂŠre âcsordulâ
			else { current = c; }

			// ha engedĂŠlyezett a letĂśltĂŠs, akkor a gomhoz hozzĂĄrendeli az aktuĂĄlis elem linkjĂŠt
			if (o.download && dl[current] !== "") {
				download.attr("href", dl[current]).fadeIn(200);
			} else {
				download.fadeOut(200);
			}

			// transition
			if (previous == current) {
				stacks.fadeOut(o.transition.duration).removeClass(o.css.current).eq(current).css("margin-left", 0).addClass(o.css.current).fadeIn(o.transition.duration);	// alaphelyzetbe ĂĄllĂ­tja a galĂŠriĂĄt > perpill az elsĹ elem lĂĄtszĂłdik
			} else {
				if (o.transition.effect == "dissolve") {
					stacks.fadeOut(o.transition.duration).removeClass(o.css.current).eq(current).addClass(o.css.current).fadeIn(o.transition.duration);		// megjelenĂ­ti az aktuĂĄlis stacket ĂŠs hozzĂĄrendeli a .current classt
				} else if (o.transition.effect == "push") {
					stacks.eq(previous).removeClass(o.css.current).animate({
						marginLeft: direction ? "-100%" : "100%"
					}, o.transition.duration);
					stacks.eq(current).addClass(o.css.current).css({
						"margin-left": direction ? "100%" : "-100%",
						"display": "block"
					}).animate({
						marginLeft: "0%"
					}, o.transition.duration);
				} else {
					stacks.fadeOut(o.transition.duration).removeClass(o.css.current).eq(current).addClass(o.css.current).fadeIn(o.transition.duration);
				}
			}

			thumbStacks.removeClass(o.css.current).eq(current).addClass(o.css.current);								// az aktuĂĄlis thumb stackhez hozzĂĄrendeli a .current classt
			positionCurrentThumb(current);
			setImgSize(stacks.eq(current), thumbStacks.eq(current));
		}

		return;
	};

	// default options
	$.fn.gallery.defaultOptions = {
		selector: {
			default:		".gbgallery",
			download:		"[data-download]"
		},
		id:					false,		// true|false - lehet megadni a galĂŠriĂĄnak
		stack:				1,			// [1..] â a megadott szĂĄmĂş fotĂłt egyszerre mutatja
		cover:				false,		// true|false â ha a fenti ĂŠrtĂŠk nem false, akkor az elsĹ kĂŠpet borĂ­tĂłnak veszi
		start:				0,			// auto|[0..] - a megadott sorszĂĄmĂş elemmel indĂ­t. Ha auto, akkor mindig az aktuĂĄlis elemnĂŠl nyĂ­lik fel
		autoplay:			false,		// true|false
		loop:				true,		// true|false
		stretch:			true,		// true|false â ha a kĂŠp kisebb, akkor stretch-elje vagy hagyja vĂĄltozatlanul
		fullsize:			false,		// true|false
		fullscreen:			false,		// true|false
		stackMatch:			false,		// true|false - ha true, akkor az egy stack-en belĂźl lĂŠvĹ kĂŠpek magassĂĄgĂĄt kompenzĂĄlja a szĂŠlessĂŠg terhĂŠre
		keyboard:			true,		// true|false - kezelje a lapozĂł billentyĹąket ĂŠs az esc-et
		toc:				false,		// true|false
		onShowReset:		false,		// true|false - ha true, akkor tĂśbbszĂśri nĂŠzegetĂŠs indĂ­tĂĄsĂĄnĂĄl mindig az elejĂŠtĹl kezdi, mĂ­g false esetĂŠn megjegyzi a pozĂ­ciĂłt
		transition: {
			effect:			"push",		// dissolve|push - kĂŠpvĂĄltĂĄs effekt
			duration:		500			// aminĂĄciĂł hossza
		},
		download:			false,		// true|false
		zoom:				false,		// true|false
		thumbnail: {
			show:			true,		// true|false
			position:		"bottom",	// top|bottom
			height:			100,
			paddingTop:		70
		},
		html: {
			modal:			"<div class='modal-gallery' tabindex='-1' role='dialog' aria-hidden='true' aria-labelledby=''><div class='modal-dialog'><div class='modal-content'><div class='modal-header'></div><div class='modal-body'></div><div class='modal-footer'></div></div></div></div>",
			imgGroup:		"<ul class='modal-img-group'></ul>",
			imgStack:		"<li class='modal-img-stack'></li>",
			imgFrame:		"<div class='modal-img-frame'></div>",
			thumbGroup:		"<ul class='modal-thumb-group'></ul>",
			thumbStack:		"<li class='modal-thumb-stack'></li>",
			thumbFrame:		"<div class='modal-thumb-frame'></div>",
			galleryTitle:	"<p class='modal-title'></p>",
			prev:			"<a class='modal-prev' href='#'><span class='icon icon-left'></span></a>",
			next:			"<a class='modal-next' href='#'><span class='icon icon-right'></span></a>",
			close:			"<a class='modal-close' href='#'><span class='icon icon-x'></span></a>",
			download:		"<a class='modal-download' href='#' target='_blank'><span class='icon icon-download'></span></a>"
		},
		css: {
			img:			"modal-img",
			cover:			"modal-img-cover",
			thumb:			"modal-thumb",
			modalHeader:	"modal-footer",
			modalBody:		"modal-body",
			modalFooter:	"modal-footer",
			current:		"current",
			reverseRatio:	"modal-img-swapratio"
		}
	};

} (jQuery));
;
//
//	Gallery module
//
//	todo legyen responsive kĂŠpmĂŠretek betĂśltĂŠsĂŠben is
//	todo vertkĂĄlissal indĂ­tson
//	todo folding esetĂŠn megoldeni a cover nĂŠlkĂźli lapozĂĄst a kĂŠt szĂŠlĂŠn
//	todo rendesen kidebugolni, hogy vertikĂĄlis scrollnĂĄl mi szĂĄmĂ­t aktuĂĄlisnak
//	todo rendesen kidebuggolni a vertikĂĄlis ki-bekapcsolgatĂĄsĂĄnĂĄl az aktuĂĄlis sctack kivĂĄlasztĂĄst (most egyel balra ugrik)
/*

1. azonosĂ­tani a kĂŠplinkeket
2. rel alapjĂĄn meghatĂĄrozni, hogy egy kĂŠp vagy galĂŠriĂĄkba sorolhatĂł
3. megjelenĂ­tĂŠs paramĂŠtereit lekĂŠrdezni
4. megjelenĂ­tĂŠs

*/


(function ( $ ) {

	$.fn.gallery2 = function ( options ) {

		var o = $.extend(true, {}, $.fn.gallery2.defaultOptions, options),
			wrap = this[0] ? $(this) : $(o.selector.default);

		// galĂŠria inicializĂĄlĂĄsa
		function initGallery(galleryItems) {
			var modal = $(o.html.modal),
				modalV = $(o.html.modalVertical),
				modalHeader = modal.find("." + o.css.modalHeader),
				modalBody = modal.find("." + o.css.modalBody),
				modalBodyV = modal.find("." + o.css.modalBodyV),
				modalFooter = modal.find("." + o.css.modalFooter),
				preloader = $(o.html.preloader),
				imgGroup = $(o.html.imgGroup),
				thumbGroup = $(o.html.thumbGroup),
				prev = $(o.html.prev),
				next = $(o.html.next),
				close = $(o.html.close),
				download = $(o.html.download),
				zoom = $(o.html.zoom),
				loadedImages = 0,							// betĂśltĂśtt kĂŠpeket szĂĄmolja. Ha elĂŠri a 10-et, megjelenĂ­ti az elsĹt ĂŠs kirakja a thumbnaileket
				gallery = [],
				dl = [],									// ebben tĂĄrolĂłdnak el a letĂśltĂŠsek linkjei
				galleryTitle = $(o.html.galleryTitle),
				stacks,										// ebbe kerĂźlnek a legenerĂĄlt stackek a lapozĂĄs kĂśvetĂŠsĂŠhez
				thumbStacks,								// ebbe kerĂźlnek a legenerĂĄlt thumbStackek a lapozĂĄs kĂśvetĂŠsĂŠhez
				current = 0,
				previous = 0,
				cover = o.cover ? 1 : 0,					// az o.cover ĂŠrtĂŠkĂŠt transzformĂĄlja 1/0-ra
				direction = true,							// false|back|forward â lapozĂĄs itĂĄnya (false cssak indulĂĄsnĂĄl)
				$w = $(window),
				body = $("body");

			/*function xhrRequest (url) {
				var xhr = new XMLHttpRequest();
				xhr.open('HEAD', url, true);
				xhr.onreadystatechange = function(){
					if ( xhr.readyState == 4 ) {
						if ( xhr.status == 200 ) {
							console.log('Size in bytes: ' + xhr.getResponseHeader('Content-Length'), xhr.imageUrl);
						} else {
							console.log('ERROR');
						}
					}
				};
				xhr.send(null);
			}*/


			function eventEndScroll(item) {

				if (item == undefined) { item = $(window); }

				var	timer = window.setTimeout(function(){}, 0);

				item.off('scroll.gallery').on('scroll.gallery', function() {
					window.clearTimeout(timer);
					timer = window.setTimeout(function() {
						item.trigger("scrollend.gallery");
					}, 200);
				});
			};

			// visszaadja, hogy adott elem hamyadik stackbe tartozik [0..n]
			function getStack(n) {
				if (n == 0 && o.cover) { return 0; }
				return Math.floor((galleryItems.length - cover) / o.stack);
			}

			// visszaadja, hogy adott sorszĂĄmĂş elem hĂĄny elemĹą stackbe tartozik
			function getStackSize(n) {
				// ha nulladik elemen ĂĄllunk ĂŠs van cover
				if (n == 0 && o.cover) { return 1; }
				// ha az utolsĂł stackben vagyunk ĂŠs van maradvĂĄnyĂŠrtĂŠk
				if (galleryItems.length - ((galleryItems.length - cover) % o.stack) <= n && 0 < (galleryItems.length - cover) % o.stack) {
					return (galleryItems.length - cover) % o.stack;
				}
				// minden mĂĄs esetben a stack mĂŠretĂŠt kapja paramĂŠterĂźl
				return o.stack;
			}

			// visszaadja, hogy adott sorszĂĄmĂş elem a stack-en belĂźl hol helyezkedik el: single|first|inline|last
			function getStackPosition(n) {
				// ha az ĂŠrtĂŠk negatĂ­v, akkor ez single, vagy ha a stackben csak egy elem van, de elĂŠrtĂźk a vĂŠgĂŠt
				if ((n - cover) % o.stack < 0 || ((n - cover) % o.stack == 0 && n == galleryItems.length - 1 )) { return "single"; }
				// ha az ĂŠrtĂŠk 0, akkor ez a stack elsĹ eleme
				if ((n - cover) % o.stack == 0) { return "first"; }
				// ha az ĂŠrtĂŠk elĂŠri a stack mĂŠretĂŠt, akkor ez a stack utolsĂł eleme, vagy ha elĂŠrtĂźk a vĂŠgĂŠt
				if ((n - cover) % o.stack == o.stack - 1 || n == galleryItems.length - 1) { return "last"; }
				// ellenkezĹ esetben ez egy sorban lĂŠvĹ elem, azaz se nem egyedĂźl ĂĄllĂł, de nem elsĹ vagy utolsĂł
				return  "inline";
			}

			// beĂĄllĂ­tja a tĂśltĂśttsĂŠg ĂŠs az aktuĂĄlis stack fĂźggvĂŠnyĂŠben, mely navigĂĄciĂłs elemek ĂŠrhetĹk el
			// ha minden kĂŠp betĂśltve, akkor bekapcsoljuk az elĹzĹ/kĂśvetkezĹ elemet annak megfelelĹen, hogy melyik elemen ĂĄllunk
			function setNavigation(c) {

				// feltĂŠtelezve, hogy az elsĹ nyĂ­lik meg, mĂ­g be nem tĂśltĹdik mindegyik, nem lehet a vĂŠgĂŠre ugrani
				if (current == 0 && galleryItems.length !== loadedImages) {
					prev.hide()
				} else {
					prev.fadeIn();								// Minden kĂŠp betĂśltve!
				}
			}

			//kĂŠpek betĂśltĂŠse
			function loadImages(c) {
				if (c == undefined) { c = 0 }					// ha nem volt megadva kezdĹĂŠrtĂŠk, akkor nullĂĄval indĂ­t
				var img = new Image(), imgWidth, imgHeight;
				img.onload = function() {
					loadedImages++;
					setNavigation();

					// console.log(this.src, imgWidth, imgHeight, c);
					// felparamĂŠterezett kĂŠp hozzĂĄadĂĄsa a DOM-hoz (pl. letĂśltĂŠs linket is!)
					imgGroup.append( $(o.html.imgStack).append(
						$(o.html.imgFrame).append(
							$("<img/>").attr({
								"src": this.src,
								"width": this.width,
								"height": this.height,
								"data-download": galleryItems.eq(c).attr("data-download")
							}).addClass(o.css.img)
						))
						.attr({
							"data-stack": getStackPosition(c),
							"data-stack-size": getStackSize(c)
						})
						//.css("padding-bottom", (parseInt(o.thumbnail.paddingTop) + parseInt(o.thumbnail.height)) )
						.addClass(function () {
							return o.cover && c == 0 ? " " + o.css.cover : "";
						}))
						.css({
							"bottom": parseInt(o.thumbnail.height) + 40
						});

					if (o.zoom) {
						modalBodyV.find("." + o.css.imgGroup).append( $(o.html.imgStack).append(
							$(o.html.imgFrame).append(
								$("<img/>").attr({
									"src": this.src,
									"width": this.width,
									"height": this.height
								}).addClass(o.css.img)
							))
							.attr({
								"data-stack": getStackPosition(c),
								"data-stack-size": getStackSize(c)
							})
							.addClass(function () {
								return o.cover && c == 0 ? " " + o.css.cover : "";
							}))
							.css({
								"bottom": parseInt(o.thumbnail.height) + 40
							});
					}

					//ha az indĂ­tĂłkĂŠp + a vele lĂĄthatĂł stack-ek betĂśltĹdtek, akkor megjelenĂ­tjĂźk ĂŠs eltĂźntetjĂźk a preloadert
					if (current + o.stack == c) {
						showCurrent(current);
						preloader.fadeOut(o.fade);
					}

					//ha mĂŠg nincs betĂśltve a teljes galĂŠria, akkor tovĂĄbb folytatjuk a kĂśvetkezĹ kĂŠp betĂśltĂŠsĂŠvel
					if (c < galleryItems.length - 1) {
						c++;
						loadImages(c);
					}
				};
				img.src = galleryItems.eq(c).attr("href");
			}

			// thumbnailek betĂśltĂŠse
			function loadThumbnails(c) {
				if (c == undefined) { c = 0 }					// ha nem volt megadva kezdĹĂŠrtĂŠk, akkor nullĂĄval indĂ­t
				var img = new Image(), imgWidth, imgHeight;
				img.onload = function() {
					thumbGroup
						.append( $(o.html.thumbStack)
							.append( $(o.html.thumbFrame)
								.append($("<img/>").attr({"src": this.src, width: this.width, height: this.height}).addClass(o.css.thumb))
								.css("opacity",0).animate({opacity:1}, o.fade))
							.attr({
								"data-stack": getStackPosition(c),
								"data-stack-size": getStackSize(c)
							})
							.addClass(function () {
								return o.cover && c == 0 ? " " + o.css.cover : "";		// ha cover, akkor a stack kĂźlĂśn megjelĂślĂŠsre kerĂźl
							})
							.on("click", function (e) {
								e.preventDefault();
								var thumb = $(this);
								//console.log("maradĂŠk: " + thumb.index() % o.stack, thumb.index());

								previous = current;			// fold effecthez kell, ha adott pozĂ­ciĂłra ugrunk

								if (thumb.index() == 0 && o.cover) {
									showCurrent(0)
								} else {
									showCurrent(thumb.index() - ((thumb.index() - cover) % o.stack))
								}

								//console.log(thumbGroup.children().eq(thumb.index() - ((thumb.index() - cover) % o.stack) ));
								//console.log(thumb.index(), (thumb.index() % o.stack) );
							})
					);

					// beĂĄllĂ­tja a thumbnail magassĂĄgĂĄt a megadott paramĂŠter alapjĂĄn
					thumbGroup.find("img").css("height", o.thumbnail.height);

					// ha mĂŠg nem tĂśltĹdĂśtt be az Ăśsszes kĂŠp, akkor a kĂśvetkezĹ betĂśltĂŠsĂŠt is elindĂ­tja
					if (c < galleryItems.length - 1) { loadThumbnails(++c); }
				};
				// ha van data-thumb paramĂŠter, akkor nem a nagy kĂŠpet hĂşzza be, hanem a kicsit
				if (galleryItems.eq(c).attr("data-thumb") !== undefined) {
					img.src = galleryItems.eq(c).attr("data-thumb");
				} else {
					img.src = galleryItems.eq(c).attr("href");
				}
			}

			// modal tĂśrlĂŠse a DOM-bĂłl
			function removeModal() {
				modal.trigger("gallerybeforedismiss");
				o.event.beforedismiss();
				modal.fadeOut(o.fade, function () {
					modal.trigger("gallerydismiss");
					o.event.dismiss();
					modal.off().remove();
				});
			}

			// galĂŠria alapelemeinek legenerĂĄlĂĄsa
			function generateGallery() {
				eventEndScroll(modalBodyV);									// scrollend esemĂŠny hozzĂĄrendelĂŠse a vertikĂĄlis nĂŠzethez
				modal.prepend(preloader);									// preloader elhelyezĂŠse
				body.append(modal.attr("id", galleryItems.attr("rel")));	// modal elhelyezĂŠse, rel id-kĂŠnt
				modalFooter.append(prev, next, close);						// navigĂĄciĂłs elemek elhelyezĂŠse
				if (o.download) { modalFooter.append(download); }			// download gomb elhelyezĂŠse
				if (o.zoom) {
					modalFooter.append(zoom);								// zoom gomb elhelyezĂŠse
					modalBodyV.on("scrollend.gallery", function () {		// scrollend-re leellenĹrzi, mely kĂŠp van a kĂŠpernyĹn
						var bodyVImages = modalBodyV.find("." + o.css.imgStack);
						var c = current;	// ebbe kerĂźl a scroll szerinti pozĂ­ciĂł, current az alapĂŠrtĂŠk
						for (var i = 0; i < galleryItems.length; i++) {
							// ha adott kĂŠp a kĂŠpernyĹn van, akkor beĂĄllĂ­tja currentnek
							if (0 <= bodyVImages.eq(i).offset().top && bodyVImages.eq(i).offset().top < $w.height() / 2) {
								//console.log("felsĹ rĂŠsz a felsĹ fĂŠlben", i, bodyVImages.eq(i).offset().top, bodyVImages.eq(i));
								c = i;
							} else if (bodyVImages.eq(i).offset().top < 0 && $w.height() < bodyVImages.eq(i).offset().top + bodyVImages.eq(i).height() ) {
								//console.log("fent ĂŠs lent is tĂşlnyĂşlik", i, bodyVImages.eq(i).offset().top, bodyVImages.eq(i));
								c = i;
							} else if (bodyVImages.eq(i).offset().top < 0 && $w.height() / 2 < bodyVImages.eq(i).offset().top + bodyVImages.eq(i).height()) {
								//console.log("az alja tĂşllĂłg a kĂŠpernyĹ felĂŠn", i, bodyVImages.eq(i).offset().top, bodyVImages.eq(i));
								c = i;
							}
						}

						for (var j = 0; j <= c; j++) {
							if (bodyVImages.eq(j).is("[data-stack='first']") || bodyVImages.eq(j).is("." + o.css.cover)) {
								current = j;
							}
						}

						//console.log("ellenĹrzĂŠs vĂŠgĂŠn", current);
						//showCurrent(current);
					});
				}

				// effect class hozzĂĄadĂĄsa a modalhoz
				if (o.transition.effect == "fold") {
					modal.addClass(o.css.effectFold);
				}

				// navigĂĄciĂłs elemek
				prev.off().on("click", function (e) {
					e.preventDefault();
					showPrev();
				});
				next.off().on("click", function (e) {
					e.preventDefault();
					showNext();
				});
				close.off().on("click", function (e) {
					e.preventDefault();
					removeModal();
				});
				zoom.off().on("click", function (e) {				// zoomra kattintva megjelenĂ­ti vertikĂĄlis galĂŠriĂĄt
					e.preventDefault();
					modal.toggleClass("modal-gallery-vertical");

					if (modal.is(".modal-gallery-vertical")) {		// ha normĂĄlrĂłl vĂĄltunk vertikĂĄlisra
						modalBodyV.scrollTop(0);					// visszaĂĄllĂ­tani alaphelyzetbem, mert kĂźlĂźnben nem fogja tudni a position().top, hogy adott kĂŠp milyen messze van a body tetejĂŠtĹl
						//console.log(current, modalBodyV.find("." + o.css.imgStack).eq(current).position().top);
						modalBodyV.scrollTop(modalBodyV.find("." + o.css.imgStack).eq(current).position().top);		// a current elemre ugrik a vertikĂĄlis listĂĄban
						$w.on("keydown.galleryvertical", function (e) {	// vertikĂĄlis billentyĹąs gĂśrgetĂŠs beĂĄllĂ­tĂĄsa (fel, le, pgup, pgdn
							if ([38].indexOf(e.keyCode) >= 0) {		// bal, fel, pgup â 37, 38, 33
								modalBodyV.animate({
									scrollTop: modalBodyV.scrollTop() - 100
								}, 100);
							}
							if ([40].indexOf(e.keyCode) >= 0) {		// jobb, le, pgdown â 39, 40, 34
								modalBodyV.animate({
									scrollTop: modalBodyV.scrollTop() + 100
								}, 100);
							}
							if ([33].indexOf(e.keyCode) >= 0) {		// bal, fel, pgup â 37, 38, 33
								modalBodyV.animate({
									scrollTop: modalBodyV.scrollTop() - $w.height()
								}, 100);
							}
							if ([34].indexOf(e.keyCode) >= 0) {		// jobb, le, pgdown â 39, 40, 34
								modalBodyV.animate({
									scrollTop: modalBodyV.scrollTop() + $w.height()
								}, 100);
							}
						});
					} else {										// ha visszavĂĄltunk normĂĄl nĂŠzetre
						$w.off("keydown.galleryvertical");			// vertikĂĄlis billentyĹąs gĂśrgetĂŠs eldobĂĄsa
						imgGroup.children().hide();					// mielĹtt bekapcsolnĂĄ az aktuĂĄlis ĂĄllapotot, elrejt minden korĂĄbbit
						showCurrent(current);
					}

					//console.log(current);
				});

				modal.trigger("gallerybeforeopen");
				o.event.beforeopen();

				modal.fadeIn(o.fade, function () {
					modalBody.append(imgGroup);				// kĂŠp kontĂŠner hozzĂĄadĂĄsa a DOM-hoz
					if (o.zoom) {							// kĂŠp kontĂŠner hozzĂĄadĂĄsa a DOM-hoz
						modalBodyV.append(imgGroup.clone());
					}
					if (o.thumbnail.show) {					// ha van thumbnail, akkor a thumb kontĂŠner hozzĂĄadĂĄsa a DOM-hoz ĂŠs betĂśltĂŠs indĂ­tĂĄsa
						modalBody.append(thumbGroup);		// thumb kontĂŠner hozzĂĄadĂĄsa a DOM-hoz
						loadThumbnails();					// thumbnailek asszinkron betĂśltĂŠse elindĂ­tva
					}
					loadImages();							// kĂŠpek asszinkron betĂśtĂŠse elindĂ­tva
					modal.trigger("galleryopen");			// esemĂŠny elsĂźtĂŠse
					o.event.open();
				});

				// billentyĹązet figyelĂŠs ha engedĂŠlyezve van
				if (o.keyboard) {
					$w.off("keydown.gallery").on("keydown.gallery", function (e) {
						if (e.keyCode == 27) { removeModal(); }						// esc
						if ([37].indexOf(e.keyCode) >= 0) { showPrev(); }	// bal, fel, pgup â 37, 38, 33
						if ([39].indexOf(e.keyCode) >= 0) { showNext(); }	// jobb, le, pgdown â 39, 40, 34
						//if ([36].indexOf(e.keyCode) >= 0) { showFirst(); }			// home
						//if ([35].indexOf(e.keyCode) >= 0) { showLast(); }			// end
					});
				}

				modal.trigger("gallerygenerated");
			}

			//ElĹzĹ stack
			function showPrev() {
				direction = false;
				previous = current;
				//showCurrent(--current);

				if (o.cover && current == 1) {		// ha a borĂ­tĂłt kĂśvetĹ elemen ĂĄllok
					current--;
				} else {							// ha bĂĄrmely mĂĄs elemen
					current -= o.stack;
				}
				showCurrent(current);
			}

			//KĂśvetkezĹ stack
			function showNext() {
				direction = true;
				previous = current;
				//showCurrent(++current);

				if (o.cover && current == 0) {		// ha borĂ­tĂł ĂĄllok
					current++;
				} else {							// ha bĂĄrmely mĂĄs elemen
					current += o.stack;
				}
				showCurrent(current);
			}

			//ElsĹ stackre ugrĂĄs
			function showFirst() {
				direction = false;
				previous = current;
				showCurrent(0);
			}

			//UtolsĂł stackre ugrĂĄs
			function showLast() {
				direction = true;
				previous = current;
				//showCurrent(galleryItems.length - 1);
				showCurrent( (galleryItems.length - cover) % o.stack == 0 ? galleryItems.length - o.stack : galleryItems.length - 1 - (((galleryItems.length - cover) % o.stack) - 1));
			}

			function getProportionalWidth(img) {
				//rw * ph pw
				//rh
			}

			// kĂŠpmĂŠretezĂŠs korrigĂĄlĂĄsa
			function setPosition(imgStack) {
				var img = imgStack.find("img"),
					imgHeight,
					imgRatio = parseInt(img.attr("width")) / parseInt(img.attr("height")),
					stackHeight =  imgStack.height(),
					stackRatio = imgStack.width() / stackHeight;

				// fold effect esetĂŠn
				if (o.transition.effect == "fold" && o.stack == 2) {

					// kĂŠparĂĄnynak megfelelĹ sĂşlyozĂĄs
					if (imgRatio > (imgGroup.width() / 2) / imgGroup.height()) {	// ha a kĂŠp fekvĹbb a kerethez kĂŠpest
						//img.css(o.style.landscapeStretch);
						img.css({
							"width": "inherit",
							"max-width": "none",
							"height": (imgGroup.width() / 2) * img.attr("height") / img.attr("width")
						});
					} else {						// ha a kĂŠp ĂĄllĂłbb a kerethez kĂŠpest
						//console.log("vertikĂĄlis", img.attr("width"), imgGroup.height(), img.attr("height"), img.attr("width") * imgGroup.height() / img.attr("height"));
						img.css({
							"height": "inherit",
							"width": img.attr("width") * imgGroup.height() / img.attr("height"),
							"max-width": "none"
							//"max-width": img.attr("width") * imgGroup.height() / img.attr("height")
						});
					}

					imgHeight = img.height();		// ĂĄtskĂĄlĂĄzott kĂŠpmĂŠret (ha ez a sor feljebb van, akkor nem ĂŠrvĂŠnyesĂźl az arĂĄnyosĂ­tĂĄs)
				} else {

					// kĂŠparĂĄnynak megfelelĹ sĂşlyozĂĄs
					if (imgRatio > stackRatio) {	// ha a kĂŠp fekvĹbb a kerethez kĂŠpest
						img.css(o.style.landscape);
					} else {						// ha a kĂŠp ĂĄllĂłbb a kerethez kĂŠpest
						img.css(o.style.portrait);
					}

					imgHeight = img.height();		// ĂĄtskĂĄlĂĄzott kĂŠpmĂŠret (ha ez a sor feljebb van, akkor nem ĂŠrvĂŠnyesĂźl az arĂĄnyosĂ­tĂĄs)
				}

				//console.log(img, stackHeight, imgHeight, (stackHeight - imgHeight) / 2);

				// fĂźggĹleges korrekciĂł
				img.css({
					"margin-top": (stackHeight - imgHeight) / 2
				});
			}

			$w.on("resize.gallery", function () {
				var items = imgGroup.find("." + o.css.current);
				for (var i = 0; i < items.length; i++) {
					setPosition(items.eq(i));
					scrollThumbs();
				}
			});

			// aktĂ­v thumbnaileket bescrollozza a kĂŠpernyĹre
			function scrollThumbs() {
				var thumbs = thumbGroup.find(".current"),
					stackLeft = thumbs.eq(0).offset().left,
					stackRight = parseInt(thumbs.last().offset().left + thumbs.last().innerWidth()),
					winWidth = $w.width();

				if (winWidth < stackRight) {								// ha jobbra tĂşlcsordul
					thumbGroup.children().eq(0).css({
						"margin-left": "-=" + (stackRight - winWidth + 15)
					});
				}
				if (stackLeft < 0) {										// ha balra tĂşlcsordul
					thumbGroup.children().eq(0).css({
						"margin-left": "-=" + (stackLeft - 15)
					});
				}
			}

			// kirajzolja az aktuĂĄls eleme(ke)t a stack-ek szĂĄmĂĄnak megfelelĹen figyelembevĂŠve a cover ĂĄllapotĂĄt is
			function showCurrent(c) {
				if (c == undefined) { current = 0 }						// ha paamĂŠter nĂŠlkĂźl hĂ­vtam meg
				//if (c < 0) { current = galleryItems.length - 1; }		// ha tĂşl alacsony, a vĂŠgĂŠre âcsordulâ
				if (c < 0) { current = (galleryItems.length - cover) % o.stack == 0 ? galleryItems.length - o.stack : galleryItems.length - 1 - (((galleryItems.length - cover) % o.stack) - 1); }		// ha tĂşl alacsony, a vĂŠgĂŠre âcsordulâ
				else if (c >= galleryItems.length) { current = 0; }		// ha tĂşl maga, az elejĂŠre âcsordulâ
				else { current = c; }

				setNavigation(current);															// beĂĄllĂ­tja a betĂśltĂśttsĂŠgnek megfelelĹ navigĂĄciĂłs elemeket

				// aktuĂĄlis kĂŠp megjelenĂ­tĂŠse
				if (o.transition.effect == "push") {
					//	todo > Ez mĂŠg vĂĄrat magĂĄra

				//	effect:fold â csak akkor mĹąkĂśdik ha a stack mĂŠrete: 2
				} else if (o.transition.effect == "fold" && o.stack == 2) {
					var prevLeft, prevRight, currentLeft, currentRight;

					// ha jobbra lapozok
					if (direction) {
						//prevLeft = imgGroup.children().eq(previous);
						//prevRight = imgGroup.children().eq(previous + 1);
						//currentLeft = imgGroup.children().eq(current);
						//currentRight = imgGroup.children().eq(current + 1);

						//console.log(previous, current);

						/*
						 1. ha nyitĂłra lĂŠpĂźnk ĂŠs a nyitĂł cover		âââ OK
						 2. ha nyitĂłra lĂŠpĂźnk ĂŠs a nyitĂł nem cover	âââ OK
						 3. ha nem nyitĂłra lĂŠpĂźnk coverrĹl			âââ OK
						 4. ha nem nyitĂłra lĂŠpĂźnk nem coverrĹl		âââ OK
						 5. ha single-re lĂŠpĂźnk nem coverrĹl		âââ OK
						 6. ha coverre lĂŠpĂźnk nem coverrĹl			âââ OK
						 7. ha coverre lĂŠpĂźnk single-rĹl			âââ OK
						*/


						// ha nyitĂłra lĂŠpĂźnk
						if (previous == current) {
							//console.log("nyitĂłra lĂŠptĂźnk");

							currentLeft = imgGroup.children().eq(current);
							currentRight = imgGroup.children().eq(current + 1);

							// ha a nyitĂł borĂ­tĂł is egyben (akkor nincs currentLeft csak currentRight)
							if (o.cover) {
								//console.log("+ ami borĂ­tĂł is egyben");
								currentRight = currentLeft;					// a jobb lesz a bal
								currentLeft = $("nonexistingobject");		// Ăźres objektumot adunk neki, hogy ne szĂĄlljon el hibĂĄval
							}

							currentLeft.addClass(o.css.current).css({
								"width": "50%",
								"margin-left": "0%",
								"z-index": 1000
							}).show();
							setPosition(currentLeft);

							currentRight.addClass(o.css.current).css({
								"width": "50%",
								"margin-left": "50%",
								"z-index": 997
							}).show();
							setPosition(currentRight);
						}

						// oldalpĂĄrrĂłl vagy hĂĄtlaprĂłl borĂ­tĂłra lĂŠpĂźnk
						if (previous !== current && current == 0 && o.cover) {
							//console.log("oldalpĂĄrrĂłl vagy hĂĄtlaprĂłl borĂ­tĂłra lĂŠpĂźnk");

							prevLeft = imgGroup.children().eq(previous);
							prevRight = imgGroup.children().eq(previous + 1);
							currentRight = imgGroup.children().eq(current);

							prevLeft.removeClass(o.css.current).fadeOut(o.transition.duration);
							prevRight.removeClass(o.css.current).fadeOut(o.transition.duration);

							currentRight.addClass(o.css.current).css({
								"width": "50%",
								"margin-left": "50%",
								"z-index": 997
							}).fadeIn(o.transition.duration);
							setPosition(currentRight);
						}

						// akĂĄrhonnan oldalpĂĄrra lĂŠpĂźnk (borĂ­tĂłrĂłl vagy oldalpĂĄrrĂłl)
						if (previous !== current && current !== 0) {
							//console.log("oldalpĂĄrra lĂŠpĂźnk");

							prevLeft = imgGroup.children().eq(previous);
							prevRight = imgGroup.children().eq(previous + 1);
							currentLeft = imgGroup.children().eq(current);
							currentRight = imgGroup.children().eq(current + 1);

							// ha borĂ­tĂłrĂłl oldalpĂĄrra (akkor nincs prevLeft csak prevRight)
							if (current == 1 && o.cover) {
								//console.log("+ borĂ­tĂłrĂłl");
								prevRight = prevLeft;						// a jobb lesz a bal
								prevLeft = $("nonexistingobject");			// Ăźres objektumot adunk neki, hogy ne szĂĄlljon el hibĂĄval
							}

							prevLeft.removeClass(o.css.current).css({ "z-index": 998});
							prevRight.removeClass(o.css.current).css({
								"z-index": 999
							}).animate({
								width: "0%"
							}, o.transition.duration, function () {
								prevRight.hide();							// miutĂĄn lement az anim elrejti
							});

							currentLeft.addClass(o.css.current).css({
								"width": "0%",
								"margin-left": "90%",
								"z-index": 1000
							}).show();
							setPosition(currentLeft);

							currentLeft.animate({
								width: "50%",
								marginLeft: "0%"
							}, o.transition.duration, function () {
								prevLeft.hide();
							});

							// ha van jobboldali oldalpĂĄr is, azaz az utolsĂł âoldalpĂĄrâ nem egy âoldalbĂłlâ ĂĄll
							if (currentRight.length > 0) {
								currentRight.addClass(o.css.current).css({
									"width": "50%",
									"margin-left": "50%",
									"z-index": 997
								}).show();
								setPosition(currentRight);
							}
						}


					// ha balra lapozok
					} else {

						//console.log(previous, current);

						/*
						 1. ha nyitĂłra lĂŠpĂźnk ĂŠs a nyitĂł cover		âââ
						 2. ha nyitĂłra lĂŠpĂźnk ĂŠs a nyitĂł nem cover	âââ
						 3. ha nem nyitĂłra lĂŠpĂźnk coverrĹl			âââ
						 4. ha nem nyitĂłra lĂŠpĂźnk nem coverrĹl		âââ
						 5. ha single-re lĂŠpĂźnk nem coverrĹl		âââ
						 6. ha coverre lĂŠpĂźnk nem coverrĹl			âââ
						 7. ha coverre lĂŠpĂźnk single-rĹl			âââ
						 */


						// oldalpĂĄrrĂłl vagy hĂĄtlaprĂłl borĂ­tĂłra lĂŠpĂźnk
						if (previous !== current && current == 0 && o.cover) {
							//console.log("balra oldalpĂĄrrĂłl a borĂ­tĂłra lĂŠpĂźnk");

							prevLeft = imgGroup.children().eq(previous);
							prevRight = imgGroup.children().eq(previous + 1);
							currentRight = imgGroup.children().eq(current);

							prevLeft.removeClass(o.css.current)
								.animate({
									width: "0%",
									marginLeft: "50%"
								}, o.transition.duration, function () {
									prevLeft.hide();
								});
							prevRight.removeClass(o.css.current).css({ "z-index": 999 });

							currentRight.addClass(o.css.current)
								.css({
									"width": "0%",
									"margin-left": "0%",
									"z-index": 1000
								})
								.show()
								.animate({
									width: "50%",
									marginLeft: "50%"
								}, o.transition.duration, function () {
									prevRight.hide();
								});
							setPosition(currentRight);
						}

						// akĂĄrhonnan oldalpĂĄrra lĂŠpĂźnk (borĂ­tĂłrĂłl vagy oldalpĂĄrrĂłl)
						if (previous !== current && current !== 0) {
							//console.log("balra oldalpĂĄrra lĂŠpĂźnk");

							prevLeft = imgGroup.children().eq(previous);
							prevRight = imgGroup.children().eq(previous + 1);
							currentLeft = imgGroup.children().eq(current);
							currentRight = imgGroup.children().eq(current + 1);

							// ha utolsĂł single oldalrĂłl (borĂ­tĂłrĂłl) oldalpĂĄrra (akkor nincs prevLeft csak prevRight)
							if (previous == 0 && o.cover) {
								//console.log("+ borĂ­tĂłrĂłl a hĂĄtlapra");
								prevRight = prevLeft;						// a jobb lesz a bal
								prevRight.fadeOut(o.transition.duration);
								prevLeft = $("nonexistingobject");			// Ăźres objektumot adunk neki, hogy ne szĂĄlljon el hibĂĄval
							}

							prevLeft.removeClass(o.css.current).css({ "z-index": 998})
								.animate({
									"width": "0%",
									"margin-left": "50%"
								}, o.transition.duration, function () {
									prevLeft.hide();							// miutĂĄn lement az anim elrejti
								});
							prevRight.removeClass(o.css.current).css({
								"z-index": 999
							});

							currentRight.addClass(o.css.current).css({
								"width": "0%",
								"margin-left": "0%",
								"z-index": 1000
							}).show();
							setPosition(currentRight);

							currentRight.animate({
								width: "50%",
								marginLeft: "50%"
							}, o.transition.duration, function () {
								prevRight.hide();
							});

							// ha van baloldali oldalpĂĄr is, azaz az utolsĂł âoldalpĂĄrâ nem egy âoldalbĂłlâ ĂĄll
							//console.log(currentLeft.length);
							if (currentLeft.length > 0) {
								currentLeft.addClass(o.css.current).css({
									"width": "50%",
									"margin-left": "0%",
									"z-index": 997
								}).show();
								setPosition(currentLeft);
							}
						}
					}

				//	effect:dissolve
				} else {
					imgGroup.children().removeClass(o.css.current).fadeOut(o.fade);					// minden elem elrejtĂŠse
					if (o.cover && current == 0) {													// ha van borĂ­tĂł ĂŠs az elsĹn ĂĄllunk
						imgGroup.children().eq(current).addClass(o.css.current).fadeIn(o.fade);
						setPosition(imgGroup.children().eq(current));
					} else {																		// minden mĂĄs esetben
						for (var i = 0; i < o.stack; i++) {											// adott stackhez valĂł kĂŠpeket kirakja a szĂŠlessĂŠgi arĂĄnyt igazĂ­tva a stack mĂŠretĂŠhez
							if (current + i < galleryItems.length) {
								imgGroup.children().eq(current + i)
									.addClass(o.css.current)
									.css({
										width: (100 / getStackSize(current)) + "%",					// a stack szĂŠlessĂŠgĂŠt az egyszerre megjelenĂ­thetĹ stackek szĂĄmĂĄval elosztja ĂĄllĂ­tja be
										"margin-left":  (100 / getStackSize(current)) * i + "%"		// a fenti ĂŠrtĂŠkhez lĂśvi be a bal margĂłt
									})
									.fadeIn(o.fade);
								setPosition(imgGroup.children().eq(current + i));
							}
						}
					}
				}

				//console.log(imgGroup.find("." + o.css.current + " img" + o.selector.download).eq(0));

				var downloadBase = imgGroup.find("." + o.css.current + " img" + o.selector.download).eq(0);

				if (downloadBase.length > 0 && downloadBase.attr(o.selector.download.replace("[","").replace("]","")) !== "") {
					download.attr("href", downloadBase.attr(o.selector.download.replace("[","").replace("]","")));
					download.fadeIn();
				} else {
					download.attr("href", "#");
					download.fadeOut();
				}

				thumbGroup.children().removeClass(o.css.current);								// current ĂĄllapot eltĂĄvolĂ­tĂĄsa

				// aktuĂĄlis thumbok currentre ĂĄllĂ­tĂĄsa
				if (o.cover && current == 0) {													// ha van borĂ­tĂł ĂŠs az elsĹn ĂĄllok
					thumbGroup.children().eq(current).addClass(o.css.current);
				} else {																		// minden mĂĄs esetben
					for (var i = 0; i < o.stack; i++) {
						if (current + i < galleryItems.length) {
							//console.log(current + i, galleryItems.eq(current + i).attr("href"));
							thumbGroup.children().eq(current + i).addClass(o.css.current);
						}
					}
				}

				// az aktĂ­v thumbnaileket bemozgatja a kĂŠpernyĹre
				scrollThumbs();
			}

			generateGallery();		// galĂŠria legenerĂĄlĂĄsa
		}

		// alap loop az wrap elemein
		return wrap.on("click", function (e) {
			var image = $(this);
			e.preventDefault();
			// ha van rel paramĂŠtere, ami nem Ăźres ĂŠs az azonosĂ­tott kĂŠplinkek kĂśzĂźl nem ez az egyetlen pĂŠldĂĄny
			if (image.is("[rel]") && image.attr("rel") !== "" && wrap.filter("[rel='" + image.attr("rel") + "']").length > 1) {
				initGallery(wrap.filter("[rel='" + image.attr("rel") + "']"));
				//console.log(image.is("[rel]") && image.attr("rel") !== "", image.attr("rel"), wrap.filter("[rel='" + image.attr("rel") + "']").length);
			} else {
				//console.log("egy kĂŠpet jelenĂ­t meg");
			}
		});
	};


	// default options
	$.fn.gallery2.defaultOptions = {
		selector: {
			default:		".gbgallery",		// alapĂŠrtelmezett wrapper ha mĂĄs nincs megadva
			download:		"[data-download]"	// alapĂŠrtelmezett letĂśltĂŠs attribĂştum
		},
		orientation:		"horizontal",		// [horizontal|vertical]
		stack:				1,					// [1..] â a megadott szĂĄmĂş fotĂłt egyszerre mutatja
		cover:				false,				// true|false â ha a fenti ĂŠrtĂŠk nem false, akkor az elsĹ kĂŠpet borĂ­tĂłnak veszi
		start:				0,					// auto|[0..] - a megadott sorszĂĄmĂş elemmel indĂ­t. Ha auto, akkor mindig az aktuĂĄlis elemnĂŠl nyĂ­lik fel
		autoplay:			false,				// true|false
		loop:				true,				// true|false
		stretch:			true,				// true|false â ha a kĂŠp kisebb, akkor stretch-elje vagy hagyja vĂĄltozatlanul
		fullsize:			false,				// true|false
		fullscreen:			false,				// true|false
		stackMatch:			false,				// true|false - ha true, akkor az egy stack-en belĂźl lĂŠvĹ kĂŠpek magassĂĄgĂĄt kompenzĂĄlja a szĂŠlessĂŠg terhĂŠre
		keyboard:			true,				// true|false - kezelje a lapozĂł billentyĹąket ĂŠs az esc-et
		toc:				false,				// true|false
		showFirst:			true,				// true|false - ha true, akkor tĂśbbszĂśri nĂŠzegetĂŠs indĂ­tĂĄsĂĄnĂĄl mindig az elejĂŠtĹl kezdi, mĂ­g false esetĂŠn megjegyzi a pozĂ­ciĂłt
		fade:				200,				// fade duration
		transition: {
			effect:			"dissolve",			// dissolve|push|fold - kĂŠpvĂĄltĂĄs effekt
			duration:		500					// aminĂĄciĂł hossza
		},
		download:			false,				// true|false - vegye-e figyelembe a data-download attribĂştumot
		zoom:				false,				// true|false - legyen-e kapcsolhatĂł zoom (vertikĂĄlis) nĂŠzet
		zoomThumbnail:		false,				// true|false - zoom nĂŠzetben jelenĂ­tse meg a thumbnaileket vagy sem
		thumbnail: {
			show:			true,				// true|false
			position:		"bottom",			// top|bottom
			height:			100,				// thumbnailek magassĂĄga
			paddingTop:		70					//
		},
		html: {
			modal:			"<div class='modal-gallery2 modal-gallery-horizontal' tabindex='-1' role='dialog' aria-hidden='true' aria-labelledby=''><div class='modal-dialog'><div class='modal-content'><div class='modal-header'></div><div class='modal-body'></div><div class='modal-body-vertical'></div><div class='modal-footer'></div></div></div></div>",
			imgGroup:		"<ul class='modal-img-group'></ul>",
			imgStack:		"<li class='modal-img-stack'></li>",
			imgFrame:		"<div class='modal-img-frame'></div>",
			thumbGroup:		"<ul class='modal-thumb-group'></ul>",
			thumbStack:		"<li class='modal-thumb-stack'></li>",
			thumbFrame:		"<div class='modal-thumb-frame'></div>",
			galleryTitle:	"<p class='modal-title'></p>",
			prev:			"<a class='modal-prev' href='#'><span class='icon icon-left'></span></a>",
			next:			"<a class='modal-next' href='#'><span class='icon icon-right'></span></a>",
			close:			"<a class='modal-close' href='#'><span class='icon icon-x'></span></a>",
			download:		"<a class='modal-download' href='#' target='_blank'><span class='icon icon-download'></span></a>",
			zoom:			"<a class='modal-zoom' href='#'><span class='icon icon-search'></span></a>",
			preloader:		"<div class='modal-preloader'>BetĂśltĂŠs folyamatbanâŚ</div>"
		},
		css: {
			img:			"modal-img",
			imgGroup:		"modal-img-group",
			imgStack:		"modal-img-stack",
			cover:			"modal-img-cover",
			thumb:			"modal-thumb",
			modalHeader:	"modal-footer",
			modalBody:		"modal-body",
			modalBodyV:		"modal-body-vertical",
			modalFooter:	"modal-footer",
			current:		"current",
			reverseRatio:	"modal-img-swapratio",
			effectFold:		"modal-effect-fold"
		},
		style: {
			landscape: {
				width: "100%",
				height: "auto"
			},
			portrait: {
				width: "auto",
				height: "100%"
			},
			landscapeStretch: {
				"width": "inherit",
				"max-width": "none",
				"height": "inherit"
			},
			portraitStretch: {
				"width": "inherit",
				"max-width": "none",
				"height": "inherit"
			}
		},
		event: {
			beforeopen:		function() {},		// megjelenĂ­tĂŠs elĹtt vĂŠgrehajtandĂł utasĂ­tĂĄsok
			open:			function() {},		// megjelenĂ­tĂŠs utĂĄn vĂŠgrehajtandĂł utasĂ­tĂĄsok
			beforedismiss:	function() {},		// bezĂĄrĂĄs elĹtt vĂŠgrehajtandĂł utasĂ­tĂĄsok
			dismiss:		function() {}		// bezĂĄrĂĄs utĂĄn vĂŠgrehajtandĂł utasĂ­tĂĄsok
		}
	};

} (jQuery));
;/*
	DOM item visibility
	Ha a megadott DOM elem rszben vagy egĂŠszben lĂĄthatĂł, akkor hozzĂĄ rendel egy class-t

	KĂŠt pluginbĂłl ĂĄll a csomag:
	$.fn.isItemVisible(), ami tulajdonkĂŠppen csak egy fĂźggvĂŠny
	$.fn.isVisible(), ami egy vagy tĂśbb class-t rendel egy elemhez ha az a paramĂŠtereknek megfelelĹen lĂĄthatĂłvĂĄ vĂĄlik

	todo	top ĂŠs bottom ĂŠrtĂŠkeket megadhatĂłvĂĄ tenni, hĂĄtha van egy fejlĂŠc, lĂĄblĂŠcâŚ
	done	lekezelni,hogy egy vagy tĂśbb elemre fonatkozik-e
	done	innerHeight â paddinggel â vagy sima height > inn
	todo	horizontĂĄlis scrollal is kiegĂŠszĂ­teni
	todo	megjelenĂŠs %-os megjelenĂŠsĂŠhez beĂĄllĂ­tani az effektet
	done	kapcsolhatĂłvĂĄ tenni, hogy a visible ĂĄllapottal jĂĄrĂł classokat scrollOut-ra levegye-e, azaz ne csak egy, hanem kĂŠtirĂĄnyĂş legyen a folyamat
*/

(function ( $ ) {

	$.fn.isVisible = function ( options ) {

		var o = $.extend(true, {}, $.fn.isVisible.defaultOptions, options),
			wrap = this.length == 0 ? $(o.selector.default) : $(this),
			assigned = this.length == 0 ? true : false;									// true|false â ha wrapper nĂŠlkĂźl (true) hĂ­vtuk meg, akkor elemenkĂŠnt a data-visible ĂŠrĂŠke lesz a hozzĂĄrendelt class


		function visible( item, partial, hidden ) {

			var t				= item.get(0),												// ĂśnmagĂĄt adja vissza
				$window			= $(window),												// window
				viewTop			= $window.scrollTop(),										// mennyit scrolloztam az oldal vĂŠge felĂŠ (def=0)
				viewBottom		= viewTop + $window.height(),								// mennyit scrolloztam az oldal eleje felĂŠ (def=window.height())
				top				= item.offset().top,										// elem top koordinĂĄtĂĄja
//				bottom			= top + item.height(),										// elem alsĂł koordinĂĄtĂĄja
				bottom			= top + item.innerHeight(),										// elem alsĂł koordinĂĄtĂĄja
				compareTop		= partial === true ? bottom : top,							// felfelĂŠ scrollnĂĄl a tetejĂŠt vagy az aljĂĄt nĂŠzze (teljes vagy rĂŠszleges megjelenĂŠs)
				compareBottom	= partial === true ? top : bottom,							// lefelĂŠ scrollnĂĄl a tetejĂŠt vagy az aljĂĄt nĂŠzze (teljes vagy rĂŠszleges megjelenĂŠs)
				clientSize		= hidden === true ? t.offsetWidth * t.offsetHeight : true;	// ellenĹrzi, hogy az adott elemnek van-e kiterjedĂŠse, azaz rejtette

			return !!clientSize && ((compareBottom <= viewBottom) && (compareTop >= viewTop));
		}

		return wrap.each(function () {

			var item = $(this),
				assignedClasses,			// ebbe kerĂźlnek a lĂĄthatĂł elemhez hozzĂĄrendelt classok
				$w = $(window);

			if (assigned) {
				assignedClasses = item.attr(o.selector.default.replace("[","").replace("]","")).replace(",", " ").replace(".", "").replace("  ", " ");	// kiveszi a vesszĹt ĂŠs a dupla szĂłkĂśzt
			} else {
				assignedClasses = o.class.replace(",", " ").replace(".", "").replace("  ", " ");			// kiveszi a vesszĹt ĂŠs a dupla szĂłkĂśzt
			}

			// ĂĄtmĂŠretezĂŠsre ĂŠs scrollra figyel az elemek megjelenĂŠsĂŠt
			$w.on("resize scroll", function () {

				// ha lĂĄthatĂł, hozzĂĄrendeli a classokat
				if ( visible( item, o.partial, o.hidden ) ) {
					item.addClass( assignedClasses );
				}

				// ha nem lĂĄtharĂł ĂŠs reverse az ĂĄllapota, akkor tĂśrli a classokat
				if ( !visible( item, o.partial, o.hidden ) && o.reverse ) {
					item.removeClass( assignedClasses );
				}
			});

			if ( visible( item, o.partial, o.hidden ) ) {
				item.addClass( assignedClasses );
			}
		});
	};

	$.fn.isVisible.defaultOptions = {
		partial: true,					// true|false â rĂŠszben (true) vagy egĂŠszen (false) lĂĄtszĂłdjon-e adott elem, hogy lefusson a plugin
		hidden: false,					// true|false - ha true, akkor a kiterjedĂŠs nĂŠlkĂźli elemek lĂĄthatĂłsĂĄgĂĄra false lesz az eredmĂŠny akkor is ha kĂŠpernyĹn vannak
		reverse: false,					// true|false - visszafelĂŠs is mĹąkĂśdjĂśn a plugon, azaz ka kikerĂźl az elem a kĂŠpernyĹrĹl, akkor tĂśrĂślje a classokat
		class: "",						// hozzĂĄrendelt classok vesszĹvel elvĂĄlasztva â abban az esetben rendeli hozzĂĄ ezeket ha plugin hĂ­vĂĄsakor megadott selectorral hĂ­vtuk
		selector: {
			default: "[data-visible]"	// default selector â ha nem adunk meg plugin hĂ­vĂĄsakor, akkor ez lesz az alapĂŠrtelmezett, illetve a tartalma hozzĂĄrendelt class
		}
	};

	/*$.fn.isItemVisible = function( partial, hidden ){

		var item		= $(this).eq(0),											// hogy tuti csak egy elemre vonatkogzzon
		t				= item.get(0),												// ĂśnmagĂĄt adja vissza
		$window			= $(window),												// window
		viewTop			= $window.scrollTop(),										// mennyit scrolloztam az oldal vĂŠge felĂŠ (def=0)
		viewBottom		= viewTop + $window.height(),								// mennyit scrolloztam az oldal eleje felĂŠ (def=window.height())
		top				= item.offset().top,										// elem top koordinĂĄtĂĄja
		bottom			= top + item.height(),										// elem alsĂł koordinĂĄtĂĄja
		bottom			= top + item.innerHeight(),									// elem alsĂł koordinĂĄtĂĄja
		compareTop		= partial === true ? bottom : top,							// felfelĂŠ scrollnĂĄl a tetejĂŠt vagy az aljĂĄt nĂŠzze (teljes vagy rĂŠszleges megjelenĂŠs)
		compareBottom	= partial === true ? top : bottom,							// lefelĂŠ scrollnĂĄl a tetejĂŠt vagy az aljĂĄt nĂŠzze (teljes vagy rĂŠszleges megjelenĂŠs)
		clientSize		= hidden === true ? t.offsetWidth * t.offsetHeight : true;	// ellenĹrzi, hogy az adott elemnek van-e kiterjedĂŠse, azaz rejtette

		return !!clientSize && ((compareBottom <= viewBottom) && (compareTop >= viewTop));
	};*/

} (jQuery));;
//
//	Makes an item linkable with the value of the attribute
//
//	<div data-linkto="link-to-a-webpage"></div>
//
//	$("[data-linkto-href]").linkTo({preventdefault:true})
//


(function ( $ ) {

	$.fn.linkTo = function ( options ) {

		var o = $.extend(true, {}, $.fn.linkTo.defaultOptions, options),
			wrap = this[0] ? $(this) : $(o.selector),
			selector = this.selector;

		wrap.css(o.css).on("click", function (e) {
			var href = $(this).attr(selector.replace("[", "").replace("]", ""));
			if (o.preventDefault) { e.preventDefault(); }
			if (href !== "") { document.location.href = href; }
		});

		return wrap;
	};

	$.fn.linkTo.defaultOptions = {
		selector: "[data-linkto]",		//	default selector
		preventDefault: false,
		css: {
			"cursor": "pointer"
		}
	};

} (jQuery));



//	OBSOLITE

(function ( $ ) {

	$.fn.esLink = function ( options ) {

		var o = $.extend(true, {}, $.fn.esLink.defaultOptions, options),
			wrap = this[0] ? $(this) : $(o.selector),
			linkSelector = this.selector;

		return wrap.each(function(){

			var linkedItem = $(this).css(o.css);
			linkHref = linkedItem.attr(linkSelector.replace("[", "").replace("]", ""));

			linkedItem.on("click", function(e) {
				if (o.preventDefault) {e.preventDefault();}
				if (linkHref !== "" && linkHref !== undefined) {
					document.location.href = linkHref;
				}
			});
		});
	};

	$.fn.esLink.defaultOptions = {
		selector: "[data-es-link]",		//	default selector
		preventDefault: false,
		css: {
			"cursor": "pointer"
		}
	};

} (jQuery));
;/*

	todo minieditot elkĂŠszĂ­teni
	Olyasmi kelle legyen, hogy megjelĂślĂśk egy szĂśveget span-nal, vagy bĂĄrmivel ĂŠs klikkre ĂĄt tudjam Ă­rni akĂĄr hĂ­zlalva,
	selectbĹl kivĂĄlasztva stb., majd ajaxon elpostolva akĂĄrhova a vĂĄltozĂĄst.

*/;
//
//	Makes a panel-group accordion
//
//	todo	modal nyitĂĄsakor minden mĂĄs modalt csukjon be (legyen kivĂŠtel?)
//	todo	âŚ.modal("show|hide") opciĂłt beĂŠpĂ­teni


(function ( $ ) {

	$.fn.modal = function ( options ) {

		defaultOptions = {
			selector: {
				default: ".modal",
				modal_dialog: ".modal-dialog",

				// modal position
				modal_top:		".modal-top",
				modal_right:	".modal-right",
				modal_bottom:	".modal-bottom",
				modal_left:		".modal-left",
				modal_center:	".modal-center"
			},
			align: "center",											// top|right|bottom|left|center
			width: "500px",
			keyboard: false,											// true|false - esc-re becsukĂłdik
			id: false,
			class: false
		};

		var o, fnToggle, wrap;

		// a sima kapcsolĂłk szortĂ­rozĂĄsa
		if (typeof options == "string") {
			fnToggle = options;
			o = $.extend(true, {}, defaultOptions);
		} else {
			o = $.extend(true, {}, defaultOptions, options);
		}

		wrap = this[0] ? $(this) : $(o.selector.default);


		// modal kapcsolĂłk definiĂĄlĂĄsa
		$.fn.modal.toggle();

		return wrap.each(function(){
			var modal = $(this),										// a modal maga (full ablakmĂŠret)
				modal_dialog = modal.find(o.selector.modal_dialog),		// a modal box rĂŠsze
				modal_width = modal_dialog.outerWidth(),				// kezdeti szĂŠlessĂŠg a responsove szĂŠlessĂŠgĂĄllĂ­tĂĄshoz
				modal_align = o.align,									// modal igazĂ­tĂĄsa
				dismiss = modal.find("[data-dismiss='modal']"),
				remove = modal.find("[data-remove='modal']"),
				$w = $(window),											// ablak wrap
				isFluid = modal.is(".modal-fluid");						// a modal szĂŠlessĂŠge fluid-e

			// ha a .modal class mellett van megadva pozĂ­ciĂł klassz, annak megfelelĹen ĂĄllĂ­tja be a pozĂ­ciĂł vĂĄltozĂł ĂŠrtĂŠkĂŠt a fĂźggĹleges korrekciĂł kiszĂĄmĂ­tĂĄsĂĄhoz
			function setModalAlign() {

				// pozĂ­ciĂł beĂĄllĂ­tĂĄsa paramĂŠter alapjĂĄn
				if (modal_align == "top")		{ modal.addClass("modal-top"); }
				if (modal_align == "right")		{ modal.addClass("modal-right"); }
				if (modal_align == "bottom")	{ modal.addClass("modal-bottom"); }
				if (modal_align == "left")		{ modal.addClass("modal-left"); }

				// pozĂ­ciĂł lekĂŠrdezĂŠse ĂŠs eltĂĄrolĂĄsa class alapjĂĄn
				if (modal.is(o.selector.modal_top))		{ modal_align = "top"; }
				if (modal.is(o.selector.modal_right))	{ modal_align = "right"; }
				if (modal.is(o.selector.modal_bottom))	{ modal_align = "bottom"; }
				if (modal.is(o.selector.modal_left))	{ modal_align = "left"; }
				if (modal.is(o.selector.modal_center))	{ modal_align = "center"; }
			}

			// fĂźggĹleges korrekciĂł az align fĂźggvĂŠnyĂŠben (leginkĂĄbb a kĂśzĂŠpre igazĂ­tottnĂĄl fontos)
			function setModalPosition(position) {
				if (position == undefined || ["center", "right", "left"].indexOf(position) >= 0) { modal_dialog.css({ "margin-top": Math.ceil(modal_dialog.outerHeight() * -0.5) }); }
			}

			// responsive szĂŠlessĂŠg kezelĂŠse â ha a beĂĄllĂ­tott minimum alĂĄ csĂśkken az ablakmĂŠret
			function setModalWidth() {
				if ($w.innerWidth() < modal_width && !isFluid) {
					modal.addClass("modal-fluid");
				} else if (!isFluid) {
					modal.removeClass("modal-fluid");
				}
			}

			// modal megjelenĂ­tĂŠse
			function showModal() {
				$(".modal").hide();						// modalok elrejtĂŠse
				modal.trigger("modalbeforelaunch");		// modal megnyitĂĄs elĹtti esemĂŠny triggelĂŠse
				modal.fadeIn(100);						// modal megjelenĂ­tĂŠse
				modal.trigger("modallaunch");			// modal megnyitĂĄs esemĂŠny triggelĂŠse a mĂŠretezĂŠshez ĂŠs igazĂ­tĂĄshoz
			}

			// modal elrejtĂŠse
			function hideModal() {
				modal.trigger("modalbeforeclose");
				modal.fadeOut(100);
				modal.trigger("modalclose");
			}

			// ĂĄtmĂŠretezĂŠsnĂŠl ĂşjraszĂĄmolja a fĂźggĹleges igazĂ­tĂĄst ĂŠs a szĂŠlessĂŠget
			$w.on("resize", function () {
				setModalPosition(modal_align);
				setModalWidth()
			});

			// a modalban lĂŠvĹ dismiss gombokat aktivĂĄlja ha vannak
			dismiss.off().on("click", function (e) {
				e.preventDefault();
				modal.fadeOut(100);
			});

			// a modalban lĂŠvĹ remove gombokat aktivĂĄlja ha vannak
			remove.off().on("click", function (e) {
				e.preventDefault();
				modal.fadeOut(100);
				modal.remove();
			});

			modal.on("modallaunch", function () {
				setModalAlign();
				setModalPosition(modal_align);
				setModalWidth();
				modal.trigger("modalopen");
			});

			if (fnToggle == "show") {
				showModal();
			}

			setModalAlign();
			setModalPosition(modal_align);
			setModalWidth();

			if (fnToggle == "hide") {
				hideModal();
			}

			// dismiss gomb definiĂĄlĂĄsa
//			$.fn.modal.dismiss();

			// toggle gomb definiĂĄlĂĄsa
//			$.fn.modal.toggle();
		});
	};

	// modal bezĂĄsĂĄra gombok definiĂĄlĂĄsa
	$.fn.modal.dismiss = function ( options ) {

		defaultOptions = {
			selector: {
				default: "[data-dismiss='modal']"
			},
			keyboard: false
		};

		var o = $.extend(true, {}, defaultOptions, options),
			wrap = this[0] ? $(this) : $(o.selector.default);

		return wrap.each(function() {
			var dismiss = $(this),
				modal = dismiss.parents(".modal");

			dismiss.on("click", function (e) {
				e.preventDefault();
				modal.trigger("modalbeforeclose");
				modal.fadeOut(100);
				modal.trigger("modalclose");
			});
		});
	};

	// modal tĂśrlĂŠs gombok definiĂĄlĂĄsa
	$.fn.modal.remove = function ( options ) {

		defaultOptions = {
			selector: {
				default: "[data-remove='modal']"
			},
			keyboard: false
		};

		var o = $.extend(true, {}, defaultOptions, options),
			wrap = this[0] ? $(this) : $(o.selector.default);

		return wrap.each(function() {
			var dismiss = $(this),
				modal = dismiss.parents(".modal");

			dismiss.on("click", function (e) {
				e.preventDefault();
				modal.trigger("modalbeforeremove");
				modal.fadeOut(100);
				modal.remove();
				modal.trigger("modalremove");
			});
		});
	};

	// modal megnyitĂĄsa gomdok definiĂĄlĂĄsa
	$.fn.modal.toggle = function ( options ) {

		defaultOptions = {
			selector: {
				default: "[data-toggle='modal']"
			}
		};

		var o = $.extend(true, {}, defaultOptions, options),
			wrap = this[0] ? $(this) : $(o.selector.default);

		return wrap.each(function() {
			var modalToggle = $(this);
			if (modalToggle.attr("data-target") !== "") {
				modalToggle.off().on("click", function (e) {
					e.preventDefault();
					$(".modal").hide();													// modalok elrejtĂŠse
					$(modalToggle.attr("data-target")).trigger("modalbeforelaunch");	// modal megnyitĂĄs elĹtti esemĂŠny triggelĂŠse
					$(modalToggle.attr("data-target")).fadeIn(100);						// modal megjelenĂ­tĂŠse
					$(modalToggle.attr("data-target")).trigger("modallaunch");			// modal megnyitĂĄs esemĂŠny triggelĂŠse a mĂŠretezĂŠshez ĂŠs igazĂ­tĂĄshoz
				});
			}
		});
	};

} (jQuery));
;//
//	NĂŠvnap lekĂŠrdezĂŠs
//
//	A selector szĂśvegĂŠt lecserĂŠlve a json adott sorĂĄnak tartalmĂĄt kiĂ­rja.
//
//	json formĂĄtuma:
//
//	"namedays": [
//		["01", "01", "Fruzsina"],
//		["01", "02", "Ăbel"],
//		["01", "03", "BenjĂĄmin, GenovĂŠva"],
//		["01", "04", "LeĂłna, Titusz"],
//		["01", "05", "Simon"],
//		...
//	]}
//
//
//	done URL-t konfigolhatĂłvĂĄ tenni


(function ( $ ) {

	$.fn.setNameDay = function ( options ) {

		var defaults = {
				path: "../lib/greenbox/js/js-data/nameday.hu.json",
				date: new Date(),
				language: "hu",
				separator: ", "
			},
			o = $.extend(true, {}, defaults, options),
			wrap = $(this);

		return wrap.each( function () {
			var nameDay = $(this);

			$.getJSON(o.path, function(data) {
				nameDay.text( data[o.date.getMonth()][o.date.getDate() - 1].join(o.separator) );
			});
		});
	};

	$.fn.getNameDay = function ( options ) {

		var defaults = {
				path: "../lib/greenbox/js/js-data/nameday.hu.json",
				date: new Date(),
				language: "hu",
				separator: ", "
			},
			o = $.extend(true, {}, defaults, options);

		$.getJSON(o.path, function(data) {
			return data[o.date.getMonth()][o.date.getDate() - 1].join(o.separator);
		});
	};

} (jQuery));


/*
var esNameday = {

	url:	"../js/js-data/esolr.nameday.hu.min.json",

	getName: function(url) {

		esNameday.url = typeof urlClass === "undefined" ? esNameday.url : url;

		var firstDay = "01/01/" + new Date().getFullYear();
		var json = null;
		var diff = parseInt( ( new Date() - new Date( firstDay ) ) / 1000 / 60 / 60 / 24 );

		$.ajax({
			'async': false,
			'global': false,
			'url': esNameday.url,
			'dataType': "json",
			'success': function(data) {
				json = data;
			}
		});

		return json.namedays[ diff ][ 2 ];
	}
};*/
;
//
//	Makes a panel-group accordion
//
//	todo	kĂ­vĂźlrĹl hĂ­vhatĂł pluginekkel kapcsolgatni a panel elemeit


(function ( $ ) {

	$.fn.panelAccordion = function ( options ) {

		defaultOptions = {
			selector: ".panel-group.accordion",		//	default selector
			set: {
				status: "default",					//	default|expanded|collapsed â first or selected is expanded|all expanded|all collapsed
				hashAutoExpand: false,				//	opens for mydomain.com#hash if available in page-title
				expanded: [],						//	undefined|[]|[0,1,2,âŚ] expands these items on launch â undefined, empty array or array listed with expandable items
				autoCollapse: false					//	when a panel opens, all others closes automatically
			},
			selectors: {
				panel:			".panel",
				expandedClass: 	"expanded",
				collapsedClass:	"collapsed",
				toggle:			"[data-panel-toggle]",
				expand:			"[data-panel-expand]",
				collapse:		"[data-panel-collapse]",
				expandAll:		"[data-panel-expandAll]",
				collapseAll:	"[data-panel-collapseAll]"
			}
		};

		var o = $.extend(true, {}, defaultOptions, options),
			wrap = this[0] ? $(this) : $(o.selector),
			linkSelector = this.selector,
			windowHash = window.location.hash;


		return wrap.each(function(){

			var panelGroup = $(this),
				panels = panelGroup.find(o.selectors.panel),
				hashPanel = panels.find(windowHash).closest(o.selectors.panel);

			init();

//			BeĂĄllĂ­tja a paramĂŠtereknek vagy URL hash-nek megfelelĹ megjelenĂŠst
			function init() {

				// Set status default, expand all or collapse all
				if (o.set.status == "expanded") {
					expandAllPanel();
				} else if (o.set.status == "collapsed") {
					collapseAllPanel();
				}

				// Set expanded panels by option. This has higher priority than expand/collapse all
				if (o.set.expanded.length > 0 && o.set.expanded !== undefined) {
					for (var i = 0; i < o.set.expanded.length; i++) {
						if (o.set.expanded[i] >= 0 && o.set.expanded[i] < panels.length) {						// ha panelen darabszĂĄmon belĂźli ĂŠrtĂŠket adunk meg
							panels.eq(o.set.expanded[i]).addClass(o.selectors.expandedClass);	// rendelje hozzĂĄ a kinyitĂĄs classt
						}
					}
				}

				// Set URL Hashed panel expanded if exists. This overwrites everything else before
				if (o.set.hashAutoExpand && windowHash !== "" && hashPanel.length > 0) {
					expandPanel(panels.index(hashPanel));
					document.location.href = windowHash;
				}

				// Event handlers
				// Toggle
				panelGroup.find(o.selectors.toggle).on("click", function(e) {
					e.preventDefault();
					var parentPanel = $(this).closest(o.selectors.panel);

					// Ha autoCollapse be van kapcsolva
					if (o.set.autoCollapse) {
						if (parentPanel.is(".expanded")) {
							collapsePanel(panels.index(parentPanel));
						} else {
							expandPanel(panels.index(parentPanel));
							collapseAllPanel(panels.index(parentPanel));
						}

					// Ha autoCollapse nincs bekapcsolva
					} else {
						togglePanel(panels.index(parentPanel));
					}
				});

				// Expand
				panelGroup.find(o.selectors.expand).on("click", function(e) {
					e.preventDefault();
					var parentPanel = $(this).closest(o.selectors.panel);
					expandPanel(panels.index(parentPanel));

					if (o.set.autoCollapse) {
						collapseAllPanel(panels.index(parentPanel))
					}
				});

				// Collapse
				panelGroup.find(o.selectors.collapse).on("click", function(e) {
					e.preventDefault();
					collapsePanel($(this).closest(o.selectors.panel).index());
				});

				// Expand all
				panelGroup.find(o.selectors.expandAll).on("click", function(e) {
					e.preventDefault();
					expandAllPanel();
				});

				// Collapse all
				panelGroup.find(o.selectors.collapseAll).on("click", function(e) {
					e.preventDefault();
					collapseAllPanel();
				});
			}

//			Kinyit vagy bezĂĄr egy panelt ĂĄllapotĂĄtĂłl fĂźggĹen
			function togglePanel(panelCounter) {
				panels.eq(panelCounter).toggleClass(o.selectors.expandedClass);
			}

//			Kinyit egy panelt
			function expandPanel(panelCounter) {
				panels.eq(panelCounter).addClass(o.selectors.expandedClass);
			}

//			BezĂĄr egy panelt
			function collapsePanel(panelCounter) {
				panels.eq(panelCounter).removeClass(o.selectors.expandedClass);
			}

//			Kinyitja mindegyiket, kivĂŠve a paramĂŠterben megadottat ha van
			function expandAllPanel(except) {
				panels.not( panels.eq(except) ).addClass(o.selectors.expandedClass);
			}

//			BezĂĄrja mindegyiket, kivĂŠve a paramĂŠterben megadottat ha van
			function collapseAllPanel(except) {
				panels.not( panels.eq(except) ).removeClass(o.selectors.expandedClass);
			}
		});
	};

} (jQuery));
;
//
//	Page preloader
//

/*
	todo	ellenĹrizni an encode-olt kĂŠpeket is!
	todo	ellenĹrizni a webfontokat is
	done	lekezelni ha a kĂŠp hibĂĄs
	todo	tĂśbbszĂśrĂśs greenbox.preload indĂ­tĂĄshoz automatikusan kĂźlĂśn namespace lĂŠtrehozĂĄs
	done	kapcsolhatĂłvĂĄ tenni, hogy publikĂĄlja a letĂśltĂŠs stĂĄtuszĂĄt
	todo	multiple backgrunddal hibĂĄt dob a tĂśbbszĂśrĂśs url()[, url()]âŚ miatt

	A byte csak akkor mĹąkĂśdik ha lokĂĄl, xhr-rel leszedhetĹ fileokkal hĂ­vjuk a fileokat
*/


(function ( $ ) {

	$.fn.preloader = function ( options ) {

		var oType = Object.prototype.toString.call( options ) === '[object Array]' ? "Array" : "Object",		// paramĂŠter tĂ­pusa
			o, wrap, preloaderProgressbar,
			_loaded = 		false,
			_percent =		0,
			_item = 		0,
			_itemloaded = 	0,
			_byte = 		0,
			_imgloading = 	"",
			_imgloaded = 	"";

		// ha nincs paramĂŠter vagy Object, akkor feltĂślti a wrap-et
		if (oType == "Object") {
			o = $.extend(true, {}, $.fn.preloader.defaultOptions, options);
			wrap = this[0] ? $(this) : $(o.selector.default);
			preloaderProgressbar = $(o.progressbar.html);
		}

		// ha publikĂĄljuk a stĂĄtuszt, akkor ellenĹrzi ĂŠs lĂŠtrehozza a greenbox namespace-t
		if (o.publishStatus) {
			if (window.greenbox == undefined) {		// global namespace ellenĹrzĂŠse
				window.greenbox = {};				// creates global namespace if not exists
			}
			window.greenbox.preloader = {};			// preloader object is created
			updateStatus();							// alapĂŠrtĂŠkek beĂĄllĂ­tĂĄsa
		}

		// tĂśltĂśttsĂŠg aktuĂĄlis ĂĄllapotĂĄnak publikĂĄlĂĄsa ha
		function updateStatus() {
			if (o.publishStatus) {
				greenbox.preloader = {				// init values
					loaded:		_loaded,			// ha minden elem betĂśltĹdĂśtt, ĂĄtvĂĄlt true-ra
					percent:	_percent,			// betĂśltĂśtt elemek szĂĄma %-osan
					item:		_item,				// Ăśsszes betĂśltendĹ elem szĂĄma
					itemloaded:	_itemloaded,		// betĂśltĂśtt elemek szĂĄma
					byte:		_byte,				// byte tĂśltĂśttsĂŠg
					imgloading:	_imgloading,		// az ĂŠpp tĂśltĹdĹ kĂŠp URL-je
					imgloaded:	_imgloaded			// a legutolsĂł betĂśltĂśtt kĂŠp URL-je
				};
			}
		}

		// ellenĹrizni, hogy lĂŠtezik-e egyĂĄltalĂĄn
		function xhrRequest (url) {
			var xhr = new XMLHttpRequest();
			xhr.open('HEAD', url, true);
			xhr.onreadystatechange = function(){
				if ( xhr.readyState == 4 ) {
					if ( xhr.status == 200 ) {
						//console.log('Size in bytes: ' + xhr.getResponseHeader('Content-Length'), xhr.imageUrl);
						return xhr.getResponseHeader('Content-Length')
					} else {
						//console.log('ERROR');
						return false;
					}
				}
			};
			xhr.send(null);
		}

		// betĂślti a kĂŠpet asszinkron
		function loadImage(url) {
			var img = new Image();
			img.onload = function() {
				_itemloaded++;											// nĂśveli a betĂśltĂśtt elemek szĂĄmĂĄt
				_percent = _itemloaded / _item * 100;					// szĂĄzalĂŠk beĂĄllĂ­tĂĄsa
				updateStatus();
				if (_itemloaded == _item) {								// ha minden elem betĂśltĹdĂśtt
					_loaded = true;										// ha minden elem betĂśltĹdĂśtt, az ĂŠrtĂŠke true-ra vĂĄltozik
					updateStatus();
					$(document).trigger("preloaded");
				}
				_imgloaded = url;
				updateStatus();
			};
			img.onerror = function() {
				_item--;												// csĂśkkenti az Ăśsszes betĂśltendĹ elemek szĂĄmĂĄt
				_percent = _itemloaded / _item * 100;					// szĂĄzalĂŠk beĂĄllĂ­tĂĄsa
				updateStatus();
				if (_itemloaded == _item) {								// ha minden elem betĂśltĹdĂśtt
					_loaded = true;										// ha minden elem betĂśltĹdĂśtt, az ĂŠrtĂŠke true-ra vĂĄltozik
					updateStatus();
					$(document).trigger("preloaded");					// betĂśltĂśttsĂŠget jelzĹ stĂĄtusz elsĂźtve
				}
			};
			img.src = url;
		}

		// paramĂŠterkĂŠnt ĂĄtvett tĂśmbben lĂŠvĹ URL-ekre meghĂ­vja a kĂŠpbetĂśltĂŠst; processArray(["url1", "url2", "url3"...])
		function processArray(arr) {
			_item += arr.length;
			updateStatus();
			for (var i = 0; i < arr.length; i++) {
				_imgloading = arr[i];
				updateStatus();
				loadImage(arr[i]);
			}
		}

		function setProgressbar() {
			$("body").append(preloaderProgressbar.show());				// progressbar elhelyezĂŠse a DOM-ban

			// szĂ­n beĂĄllĂ­tĂĄsa
			if (o.progressbar.color !== false) { preloaderProgressbar.css("background-color", o.progressbar.color); }

			// magassĂĄg beĂĄllĂ­tĂĄsa
			if (o.progressbar.height !== false) { preloaderProgressbar.css("height", o.progressbar.height); }

			// pozĂ­ciĂł beĂĄllĂ­tĂĄsa
			if (o.progressbar.position == "center") { preloaderProgressbar.css({ top: "50%", "margin-top": Math.ceil(preloaderProgressbar.height() / 2) * -1});
			} else if (o.progressbar.position == "bottom") { preloaderProgressbar.css({ top: "auto", bottom: "0"}); }

			var sI = setInterval(function () {							// betĂśltĂŠs vĂŠgĂŠig adott idĹkĂśzĂśnkĂŠnt frissĂ­ti a progressbar ĂĄllapotĂĄt
				preloaderProgressbar.css("width", _percent + "%");		// szĂŠlessĂŠg kĂśvetĂŠse
				if (_loaded) {
					clearInterval(sI);
					var sT = setTimeout(function () {
						clearTimeout(sT);
						preloaderProgressbar.hide();
						$(document).trigger("preloadedafter");			// elsĂźti a betĂśltĂŠs vĂŠge utĂĄni esemĂŠnyt
						preloaderProgressbar.remove();					// tĂśrli a progressbart a DOM-bĂłl
					}, o.progressbar.delay);
				}
			}, o.progressbar.interval);
		}

		$(document).trigger("preloadstart");							// elsĂźti a betĂśltĂŠs kezdete esemĂŠnyt

		// ha nincs kikapcsolva a preloader, elkezdi megjelenĂ­ti a preloadert
		if (o.progressbar !== false) { setProgressbar(); }

		// ha nincs paramĂŠter vagy Object, akkor vĂŠgignĂŠzi az Ăśsszes wrap-ben lĂŠvĹ elemet
		if (oType == "Object") {
			wrap.each(function () {
				var item = $(this);
				// img tagek betĂśltĂŠse
				if (o.img && item.is("img") && item.attr("src") !== "") {
					_item++;											// nĂśveli az Ăśsszes betĂśltendĹ elem szĂĄmĂĄt
					_imgloading = item.attr("src");
					updateStatus();
					loadImage(item.attr("src"));
				}
				// css backgroundok betĂśltĂŠse
				if (o.css && item.css("background-image") !== "none") {
					_item++;											// nĂśveli az Ăśsszes betĂśltendĹ elem szĂĄmĂĄt
					_imgloading = item.css("background-image").replace("url(", "").replace(")", "");
					updateStatus();
					loadImage(item.css("background-image").replace("url(", "").replace(")", ""));
				}
			});

			// ha kĂźlĂśn tĂśmbben is csaptunk hozzĂĄ kĂŠpeket, akkor azokat is elĹtĂślti
			if (o.images.length > 0) {
				processArray(o.images);
			}
		}

		// ha a paramĂŠter csak Array, akkor azokat az elemeket tĂślti be
		if (oType == "Array") {
			processArray(options);
		}

		return;
	};


	// default options
	$.fn.preloader.defaultOptions = {
		selector: {
			default: "*"
		},
		images:			[],				// betĂśltendĹ kĂŠpeket tĂśmbben is ĂĄt lehet adni akĂĄr pluszban akĂĄr kizĂĄrĂłlagosan
		publishStatus:	true,			// true|false â todo	lĂŠtrehozza a greenbox nĂŠvteret ĂŠs folyamatosan frissĂ­ti benne a preload infĂłkat
		img:			true,			// true|false - ellenĹrzi az img tageket
		css:			true,			// true|false - ellenĹrzi a css-sel hozzĂĄrendelt hĂĄttereket
		progressbar: {					// {}|false - ha nem false, akkor figyelembe veszi a paramĂŠtereket
			html:		"<div class='preloader-progressbar'></div>",
			type:		"line",			// line|percent|linepercent
			position:	"top",			// top|center|bottom
			color:		false,			// #XXXXXX - hexa code for color
			height:		false,			// magassĂĄg megadĂĄsa; ha false, akkor 3px magas alapbĂłl
			interval:	50,				// ilyen idĹkĂśzĂśnkĂŠnt ellenĹrĂ­zze a tĂśltĂśttsĂŠgi ĂĄllapotot
			delay:		500				// betĂśltĂŠs utĂĄn ennyi idĹvel tĂźntesse el magĂĄt
		}
	};

} (jQuery));
;
//
//	BeĂĄgyazott (iframe, object stb.) elemek responsive mĂŠretfeloldĂĄsa
//

/*
	A problĂŠma
	Responsive iframe beĂĄgyazĂĄs csak Ăşgy mĹąkĂśdik, ha az iframe szĂŠlessĂŠgĂŠt ĂŠs magassĂĄgĂĄt 100%-ra ĂĄllĂ­tjuk
	ĂŠs az iframe-et egy alakĂ­thatĂł mĂŠretĹą keretbe helyezzĂźk, mely relative pozĂ­ciĂłjĂş, 100% szĂŠles ĂŠs
	a magassĂĄgĂĄt padding-bottommal %-an vagy abszolĂşt ĂŠrtĂŠkben meg tudjuk hatĂĄrozni.
	Ennek hĂĄtrĂĄnya, hogy az iframe magassĂĄga Ăśsszeesik.

	A megoldĂĄs
	A plugin megnĂŠzi, hogy az iframe megadott mĂŠretei milyen arĂĄnyĂşak ĂŠs a magassĂĄgĂĄt annak megfelelĹen
	ĂĄllĂ­tja be %-os vagy abszolĂşt ĂŠrtĂŠkkel.

	A mĹąkĂśdĂŠs
	1) AzonosĂ­tja az iframe-et (vagy objektumot, amit megadunk wrapperkĂŠnt),
	2) iframe-nek beĂĄllĂ­tja a css objektumot (szĂŠlessĂŠg, magassĂĄg 100%-ra stb.)
	3) becsomagolja az iframe-et egy containerbe, ami meghatĂĄrozza majd a magassĂĄg arĂĄnyĂĄt
*/


(function ( $ ) {

	$.fn.responsiveEmbed = function ( options ) {

		defaultOptions = {
			selector: {
				default: "iframe"
			},
			defaultHeight: "500px",				// ha nincs megadva magassĂĄg, ez lesz beĂĄllĂ­tva
			html: {
				iframeContainer: "<div/>"
			},
			css: {
				iframeContainer: {				// kontĂŠner alapstĂ­lus
					position: "relative",
					width: "100%",
					height: "0",
					overflow: "hidden"
				},
				iframe: {						// iframe alapstĂ­lus
					position: "absolute",
					top: 0,
					left: 0,
					width: "100%",
					height: "100%"
				}
			},
			event: {
				beforeInit: function () {},
				afterInit: function () {}
			}
		};

		var o = $.extend(true, {}, defaultOptions, options),
			wrap = this.selector == "" ? $(o.selector.default) : $(this);

		return wrap.each(function () {

			o.i = {																					// belsĹ vĂĄltozĂłk
				iframe: $(this),
				iframeContainer: $(o.html.iframeContainer).css(o.css.iframeContainer),
				rawWidth: undefined,																// eredetileg megadott szĂŠlessĂŠg vĂĄltozĂłja
				rawHeight: undefined,																// eredetileg megadott magassĂĄg vĂĄltozĂłja
				width: "100%",
				height: o.defaultHeight
			};

			o.i.rawWidth = o.i.iframe.attr("width");
			o.i.rawHeight = o.i.iframe.attr("height");

			o.event.beforeInit(o);																	// esemĂŠnyfĂźggvĂŠnyt triggel elĹtte

			// _ * px || _ * %
			if (o.i.rawHeight !== undefined && o.i.rawHeight.indexOf("px") > 0 || o.i.rawHeight !== undefined && o.i.rawHeight.indexOf("%") > 0) {
				o.i.height = o.i.rawHeight;															// magassĂĄgnak beĂĄllĂ­tja az ĂŠrtĂŠket
			}
			// px * px
			if (o.i.rawHeight !== undefined && o.i.rawHeight.indexOf("px") > 0 && o.i.rawWidth !== undefined && o.i.rawWidth.indexOf("px") > 0) {									// px * px
				o.i.height = (Number(o.i.rawHeight.replace("px","")) / Number(o.i.rawWidth.replace("px","")) * 100) + "%";	// magassĂĄgnak a magassĂĄg szĂŠlessĂŠghez viszonyĂ­tott %-os ĂŠrtĂŠkĂŠt ĂĄllĂ­tja be
			}
			// % * %
			if (o.i.rawHeight !== undefined && o.i.rawHeight.indexOf("%") > 0 && o.i.rawWidth !== undefined && o.i.rawWidth.indexOf("%") > 0) {									// % * %
				o.i.height = (Number(o.i.rawHeight.replace("%","")) / Number(o.i.rawWidth.replace("%","")) * 100) + "%";	// magassĂĄgnak a magassĂĄg szĂŠlessĂŠghez viszonyĂ­tott %-os ĂŠrtĂŠkĂŠt ĂĄllĂ­tja be
			}

			o.i.iframe.css(o.css.iframe).wrap(o.i.iframeContainer.css("padding-bottom", o.i.height));						// iframe responsive megjelenĂŠs ĂŠs becsomagolĂĄs

			o.event.afterInit(o);																	// esemĂŠnyfĂźggvĂŠnyt triggel utĂĄna
		});
	};

} (jQuery));
;
//
//	Scroller
//

/*
	ĂltalĂĄnos mĹąkĂśdĂŠs

	FeltĂŠtelek:
	â˘ kellenek blokkok, amiket egymĂĄs mellĂŠ rendeznĂŠnk,
	â˘ kell egy row, aminek a szĂŠlessĂŠge kĂśveti a hĂĄrom egymĂĄs mellĂŠ rendezett blokkĂŠt ĂŠs egyenesen tartja Ĺket,
	â˘ kell egy wrapper, amin belĂźl a row mozgatĂĄsra kerĂźl
	â˘ a slider szĂŠlessĂŠgĂŠt a wrapper hatĂĄrozza meg!
*/

(function ( $ ) {

	$.fn.scroller = function ( options ) {

		var o = $.extend(true, {}, $.fn.scroller.defaultOptions, options),
			wrap = $(this);

		wrap.each(function () {
			var wrapper = $(this),
				row = wrapper.children(o.row).first(),
				blocks = row.children(o.block),
				blockLength = blocks.length,
				firstBlock,
				lastBlock,
				loop,
				timer;


			// elemek inicializĂĄlĂĄsa, alapĂŠrtĂŠkek beĂĄllĂ­tĂĄsa
			function init() {

				// az elsĹ beĂĄllĂ­tĂĄsa
				firstBlock = blocks.first();
				lastBlock = blocks.last();

				// alap stĂ­lusok beĂĄllĂ­tĂĄsa
				wrapper.css(o.style.wrapper);
				row.css(o.style.row);
				blocks.css(o.style.blocks).css(o.style.anim);
				blocks.filter(":nth-child(n+2)").hide();			// a kezdeti border elcsĂşszĂĄsokat fixĂĄlja

				// szĂŠlessĂŠgek beĂĄllĂ­tĂĄsa
				row.css("width", (blockLength * 100) + "%");
				row.children().css("width", (100 / blockLength) + "%");

				if (blockLength > 1) {
					var timer = setTimeout(function () {
						startLoop();
						setEventhandlers();							// a hover esemĂŠnyt is csak akkor kezeli le ha egynĂŠl tĂśbb elem van
					}, o.delay);
				}
			}

			function setEventhandlers() {
				row.children().hover(
					function () {
						stopLoop();
					},
					function () {
						startLoop();
					});
			}

			// loop indĂ­tĂĄsa
			function startLoop() {

				blocks.css({
					"transition-duration": o.animDuration,
					"-o-transition-duration": o.animDuration,
					"-moz-transition-duration": o.animDuration,
					"-webkit-transition-duration": o.animDuration
				});

				loop = setInterval(function() {
					blocks.show();
					setNext();
				}, o.duration);
			}

			// stop loop
			function stopLoop() {
				clearInterval(loop);

			}

			// kĂśvetkezĹ slide
			function setNext() {
				firstBlock.css(o.style.firstMinus);
				var timer = setTimeout(function () {
					firstBlock.insertAfter( lastBlock );
					firstBlock = row.children().first();
					lastBlock = row.children().last();
					lastBlock.css(o.style.firstZero);
				}, o.duration / 2)
			}

			init();
		});
	};


//	--------------------------------------------------------------------------------------------------------------------
//	Default values

	$.fn.scroller.defaultOptions = {
		delay: 0,
		duration: 5000,
		animDuration: "2s",
		selector: {
			row: "",
			block: ""
		},
		style: {
			wrapper: {
//				"width": "500px",
				"position": "relative",
				"overflow": "hidden"
			},
			row: {},
			blocks: {
				"float": "left",
				"margin-left": "0%",
				"margin-right": 0
			},
			firstZero: {
				"margin-left": "0%"
			},
			firstMinus: {
				"margin-left": "-100%"
			},
			anim: {
				"transition-property": "all",
				"-o-transition-property": "all",
				"-moz-transition-property": "all",
				"-webkit-transition-property": "all",
				"transition-timing-function": "ease-in-out",
				"-o-transition-timing-function": "ease-in-out",
				"-moz-transition-timing-function": "ease-in-out",
				"-webkit-transition-timing-function": "ease-in-out"
			}
		}
	};
} (jQuery));;
//
//	Selectet formĂĄzhatĂł wrappel veszi kĂśrbe
//

//	OnChange-re frissĂ­ti a wrap szĂśvegmezĹjĂŠt

(function ( $ ) {

	$.fn.select = function ( options ) {

		defaultOptions = {
			selector: {
				default: ".select"
			},
			css: {
				container: "select-container",
				selectText: "select-text",
				selectSymbol: "select-symbol",
				selectIcon: "select-icon"
			},
			style: {
				select: {
					"width": "100%",
					"opacity": 0,
					"-moz-opacity": 0,
					"filter": "unquote('alpha(opacity=0)')"
				}
			},
			copyCSS: true,		// true|false â mĂĄsolja a select classait a containerre kivĂŠve a .select-et
			removeCSS: false,	// true|false â tĂśrli a classokat a forrĂĄsselectrĹl
			copyID: true,		// true|false - ha true, akkor a prefixszel kiegĂŠszĂ­tve ĂĄtemeli a select ID-jĂŠt
			removeID: false,	// true|false - ha true, akkor tĂśrlis a forrĂĄsselect ID-jĂĄt
			IDPrefix: "sc-",	// [string] â ID mĂĄsolĂĄskor ez lesz a container ID prefix, hogy ne akadjon a selecttel
			autoFormat: true	// true|false - ha be van kapcsolva, akkor a plugn rejti el az eredeti selectet
		};

		var o = $.extend(true, {}, defaultOptions, options),
			wrap = this[0] ? $(this) : $(o.selector.default);

		return wrap.each(function () {
			var sel = $(this),
				selContainer = $("<div/>").addClass(o.css.container),
				selText = $("<span/>").addClass(o.css.selectText),
				selIcon = $("<span/>").addClass(o.css.selectIcon),
				selSymbol = $("<span/>").addClass(o.css.selectSymbol);

			sel.wrap(selContainer).before(selText).before(selSymbol);
			selText.text(sel.children(":selected").text());

			// forrĂĄs select elrejtĂŠse
			if (o.autoFormat) {
				sel.css(o.style.select)
			}

			// ha a class mĂĄsolĂĄs bekapcsolva
			if (o.copyCSS) {
				sel.parent().addClass(sel.attr("class").replace("select", ""));
			}

			// ha class tĂśrlĂŠs be van ĂĄllĂ­tva, a forrĂĄs selectrĹl tĂśrĂśl minden classt
			if (o.removeCSS) {
				sel.removeClass();
			}

			// ha az ID mĂĄsolĂĄs bekapcsolva
			if (o.copyID && sel.attr("id")) {
				sel.parent().attr("id", o.IDPrefix + sel.attr("id"));
			}

			// ha id tĂśrlĂŠs be van ĂĄllĂ­tva, a forrĂĄs selectrĹl tĂśrli az id-t
			if (o.removeID) {
				sel.removeAttr("id");
			}

			// onChange-re frissĂ­ti a text tartalmĂĄt
			sel.on("change", function (e) {
				selText.text(sel.children(":selected").text());
			});
		});
	}

} (jQuery));;//
//	Select Go To based on its value if value attribute exists
//	todo target
//


(function ( $ ) {

	$.fn.selectGoTo = function ( options ) {

		var defaultOptions = {
			selector: ".select--goto"
		};

		var o = $.extend({}, defaultOptions, options),
			wrap = this[0] ? $(this) : $(o.selector);

		return wrap.each(function(){
			var selectItem = $(this);
			selectItem.change(function () {
				if (selectItem.children("[value='" + selectItem.val() + "']").length > 0 ) {
					location.href = selectItem.val();
				}
			});
		});
	};

} (jQuery));