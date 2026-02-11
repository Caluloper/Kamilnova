"undefined" == typeof jQuery.migrateMute && (jQuery.migrateMute = !0),
    function (a, b, c) {
        function d(c) {
            var d = b.console;
            f[c] || (f[c] = !0, a.migrateWarnings.push(c), d && d.warn && !A.migrateMute && (d.warn("JQMIGRATE:" + c), a.migrateTrace && d.trace && d.trace()))
        }
        función e(b, c, e, f) {
            if (Object.defineProperty) intente {
                return void Object.defineProperty(b, c, {
                    configurable: !0,
                    enumerable: !0,
                    get: function () {
                        return d(f), e
                    },
                    set: function (a) {
                        d(f), e = a
                    }
                })
            } catch (g) {}
            a._definePropertyBroken = !0, b[c] = e
        }
        a.migrateVersion = "1.4.1";
        var f = {};
        a.migrateWarnings = [], b.console && b.console.log && b.console.log("JQMIGRATE: Migrate está instalado" + (a.migrateMute ? "" : "con el registro activo") + " , versión " + a.migrateVersion), a.migrateTrace === c && (a.migrateTrace = !0), a.migrateReset = function () {
            f = {}, a.migrateWarnings.length = 0
        }, "BackCompat" === document.compatMode && d("jQuery no es compatible con el Modo Quirks");
        var g = a("<input / > ", {
                tamaño: 1
            }).attr(" tamaño ") && a.attrFn,
            h = a.attr,
            i = a.attrHooks.value && a.attrHooks.value.get || function () {
                return null
            },
            j = a.attrHooks.value && a.attrHooks.value.set || function () {
                return c
            },
            k = / ^ (?: input | button) $ /
        i, l = / ^ [238] $ /, m = / ^ (?: enfoque automático | reproducción automática | asíncrono | verificado | controles | diferir | deshabilitado | oculto | bucle | múltiple | abierto | solo lectura | requerido | alcance | seleccionado) $ /
        i, n = / ^ (?: verificado | seleccionado) $ /i;
        e(a, "attrFn", g || {}, "jQuery.attrFn está en desuso "), a.attr = function (b, e, f, i) {
            var j = e.toLowerCase(),
                o = b && b.nodeType;
            return i && (h.length < 4 && d("jQuery.fn.attr (props, pass) está en desuso"), b && !l.prueba(o) && (g ? e en g : a.isFunction(a.fn[e]))) ? a(b)[e](f) : ("type" === e && f! == c && k.test(b.nodeName) && b.parentNode && d("No se puede cambiar el 'tipo' de una entrada o botón en IE 6/7/8"), !a.attrHooks[j] && m.test(j) && (a.attrHooks[j] = {
                get: function (b, d) {
                    var e, f = a.prop(b, d);
                    return f === !0 || "boolean"! = typeof f && (e = b.getAttributeNode(d)) && e.nodeValue! == !1 ? d.toLowerCase() : c
                },
                set: function (b, c, d) {
                    var e;
                    return c === !1 ? a.removeAttr(b, d) : (e = a.propFix[d] || d, e en b && (b[e] = !0), b.setAttribute(d, d.toLowerCase())), d
                }
            }, n.test(j) && d("jQuery.fn.attr ('" + j + "') podría usar la propiedad en lugar del atributo")), h.call(a, b, e, f))
        }, a.attrHooks.value = {
            get: function (a, b) {
                var c = (a.nodeName || "").toLowerCase();
                return "button" === c ? i.aplicar(esto, argumentos) : ("input"! == c && "option"! == c && d("jQuery.fn.attr ('value') ya no obtiene propiedades"), b en a ? a.value : null)
            },
            set: function (a, b) {
                var c = (a.nodeName || "").toLowerCase();
                return "button" === c ? j.apply(this, argumentos) : ("input "! == c && " option "! == c && d(" jQuery.fn.attr ('value', val) ya no establece propiedades "), void(a.value = b))
            }
        };
        var o, p, q = a.fn.init,
            r = a.find,
            s = a.parseJSON,
            t = / ^ \ s * </,
            u = / \ [(\ s * [- \ w] + \ s *) ( [~ | ^ $ *]? =) \ s * ([- \ w #] *? # [- \ w #] *) \ s * \] /,
            v = / \ [(\ s * [- \ w] + \ s *) ([~ | ^ $ *]? =) \ s * ([- \ w #] *? # [- \ w #] *) \ s * \] /
        g, w = / ^ ([^ <] *) (<[\ w \ W] +>) ([^>] *) $ /;
        a.fn.init = function (b, e, f) {
            var g, h;
            return b && "string" == typeof b && !a.isPlainObject(e) && (g = w.exec(a.trim(b))) && g[0] && (t.test(b) || d("$ (html) Las cadenas HTML deben comenzar con '<' carácter"), g[3] && d("$ (html) texto HTML después de ignorar la última etiqueta"), "#" = == g[0].charAt(0) && (d("La cadena HTML no puede comenzar con un carácter '#'"), a.error("JQMIGRATE: Cadena selectora no válida (XSS)")), e && e.context && e.context.nodeType && (e = e.context), a.parseHTML) ? q.call(this, a.parseHTML(g[2], e && e.ownerDocument || e || document, !0), e, f) : (h = q.apply(esto, argumentos), b && b.selector! == c ? (h.selector = b.selector, h.context = b.context) : (h.selector = "string" == typeof b ? b : "", b && (h.context = b.nodeType ? b : e || document)), h)
        }, a.fn.init.prototype = a.fn, a.find = function (a) {
            var b = Array.prototype.slice.call(argumentos);
            if ("string" == typeof a && u.test(a)) intente {
                document.querySelector(a)
            } catch (c) {
                a = a.replace(v, function (a, b, c, d) {
                    return "[" + b + c + '"' + d + '"]'
                });
                intente {
                    document.querySelector(a), d("Debe seleccionarse el selector de atributos con '#':" + b[0]), b[0] = a
                } catch (e) {
                    d("Selector de atributos con '#' no se corrigió: " + b[0])
                }
            }
            return r.apply(this, b)
        };
        var x;
        for (x in r) Object.prototype.hasOwnProperty.call(r, x) && (a.find[x] = r[x]);
        a.parseJSON = function (a) {
            return a ? s.apply(this, argumentos) : (d("jQuery.parseJSON requiere una cadena JSON válida"), nulo)
        }, a.uaMatch = function (a) {
            a = a.toLowerCase();
            var b = / (chrome) [\ /] ([\ w.] +) /.exec(a) || / (webkit) [\ /] ([\ w.] +) /.exec(a) || / (opera) (?:. * version |) [\ /] ([\ w.] +) /.exec(a) || / (msie) ([\ w.] +) /.exec(a) || a.indexOf("compatible") < 0 && / (mozilla) (?:. *? rv: ([\ w.] +) |) /.exec(a) || [];
            return {
                navegador: b[1] || "",
                versión: b[2] || "0"
            }
        }, a.browser || (o = a.uaMatch(navigator.userAgent), p = {}, o.browser && (p[o.browser] = !0, p.version = o.version), p.chrome ? p.webkit = !0 : p.webkit && (p.safari = !0), a.browser = p), e(a, "navegador", a.browser, "jQuery.browser está en desuso"), a.boxModel = a.support.boxModel = "CSS1Compat" === document.compatMode, e(a, "boxModel", a.boxModel, "jQuery.boxModel está en desuso"), e(a.support, "boxModel", a.support.boxModel, "jQuery.support.boxModel está en desuso"), a.sub = function () {
            function b(a, c) {
                return new b.fn.init(a, c)
            }
            a.extend(!0, b, this), b.superclass = this, b.fn = b.prototype = this(), b.fn.constructor = b, b.sub = this.sub, b.fn.init = function (d, e) {
                var f = a.fn.init.call(this, d, e, c);
                devuelve f instancia de b ? f : b(f)
            }, b.fn.init.prototype = b.fn;
            var c = b(documento);
            return d("jQuery.sub () está en desuso "), b
        }, a.fn.size = function () {
            return d(" jQuery.fn.size () está en desuso; use la propiedad .length "), this.length
        };
        var y = !1;
        a.swap && a.each(["height", "width", "confiableMarginRight"], function (b, c) {
            var d = a.cssHooks[c] && a.cssHooks[c].get;
            d && (a.cssHooks[c].get = function () {
                var a;
                return y = !0, a = d.apply(this, argumentos), y = !1, a
            })
        }), a.swap = function (a, b, c, e) {
            var f, g, h = {};
            y || d("jQuery.swap () no está documentado y está en desuso");
            para(g en b) h[g] = a.style[g], a.style[g] = b[g];
            f = c.aplique(a, e || []);
            para(g en b) a.style[g] = h[g];
            return f
        }, a.ajaxSetup({
            convertidores: {
                "text json": a.parseJSON
            }
        });
        var z = a.fn.data;
        a.fn.data = function (b) {
            var e, f, g = this[0];
            return !g || "events"! == b || 1! == argumentos.length || (e = a.data(g, b), f = a._data(g, b), e! == c && e! == f || f === c) ? z.apply(esto, argumentos) : (d("El uso de jQuery.fn.data ('eventos') está en desuso"), f)
        };
        var A = / \ /(java | ecma) script / i;
        a.clean || (a.clean = función(b, c, e, f) {
            c = c || documento, c = !c.nodeType && c[0] || c, c = c.ownerDocument || c, d("jQuery.clean () está en desuso ");
            var g, h, i, j, k = [];
            if (a.merge(k, a.buildFragment(b, c).childNodes), e)
                for (i = function (a) {
                        return !a.type || A.test(a.type) ? f ? f.push(a.parentNode ? a.parentNode.removeChild(a) : a) : e.appendChild(a) : void 0
                    }, g = 0; null! = (h = k[g]); g++) a.nodeName(h, "script") && i(h) || (e.appendChild(h), "undefined"! = typeof h.getElementsByTagName && (j = a.grep(a.merge([], h.getElementsByTagName("script")), i), k.splice.apply(k, [g + 1, 0].concat(j)), g + = j.length));
            return k
        });
        var B = a.event.add,
            C = a.event.remove,
            D = a.event.trigger,
            E = a.fn.toggle,
            F = a.fn.live,
            G = a.fn.die,
            H = a.fn.load,
            I = "ajaxStart | ajaxStop | ajaxSend | ajaxComplete | ajaxError | ajaxSuccess ",
            J = new RegExp(" \\ b (?: " + I + ") \\ b "),
            K = / (?: ^ | \ s) hover (\ . \ S + |) \ b /,
            L = función(b) {
                return "string"! = Typeof b || a.event.special.hover ? B : (K.test(b) && d("'hover' pseudo -event está en desuso, use 'mouseenter mouseleave' "), b && b.replace(K, " mouseenter $ 1 mouseleave $ 1 "))
            };
        a.event.props && " attrChange "! == a.event.props[0] && a.event.props.unshift("attrChange", "attrName", "relatedNode", "srcElement"), a.event.dispatch && e(a.event, "handle", a.event.dispatch, "jQuery.event.handle is indocumentado y en desuso "), a.event.add = function (a, b, c, e, f) {
            a! == document && J.test(b) && d(" Los eventos AJAX deben adjuntarse al documento: " + b), B.call(this, a, L(b || ""), c, e, f)
        }, a.event.remove = function (a, b, c, d, e) {
            C.llamada(this, a, L(b) || "", c, d, e)
        }, a.each(["load", "unload", "error"], function (b, c) {
            a.fn[c] = function () {
                var a = Array.prototype.slice.call(argumentos, 0);
                devuelve "load" === c && "string" == typeof a[0] ? H.apply(esto, a) : (d("jQuery.fn." + c + "() está en desuso"), a.splice(0, 0, c), argumentos.length ? this.bind.apply(this, a) : (this.triggerHandler.apply(this, a), this))
            }
        }), a.fn.toggle = function (b, c) {
            if (!a.isFunction(b) || !a.isFunction(c)) return E.apply(esto, argumentos);
            d("jQuery.fn.toggle (handler, handler ...) está en desuso");
            var e = argumentos,
                f = b.guid || a.guid++,
                g = 0,
                h = función(c) {
                    var d = (a._data(this, "lastToggle" + b.guid) || 0) % g;
                    devuelve a._data(this, "lastToggle" + b.guid, d + 1), c.preventDefault(), e[d].aplicar(esto, argumentos) || !1
                };
            para(h.guid = f; g < e.length;) e[g++].guid = f;
            devuelve this.click(h)
        }, a.fn.live = función(b, c, e) {
            return d("jQuery.fn.live () está en desuso"), F ? F.aplicar(esto, argumentos) : (a(this.context).on(b, this.selector, c, e), this)
        }, a.fn.die = function (b, c) {
            return d("jQuery.fn.die () está en desuso"), G ? G.apply(esto, argumentos) : (a(this.context).off(b, this.selector || "**", c), this)
        }, a.event.trigger = function (a, b, c, e) {
            return c || J.test(a) || d("Los eventos globales están indocumentados y en desuso"), D.call(this, a, b, c || document, e)
        }, a.each(I.split(" | "), función(b, c) {
            a.event.special[c] = {
                setup: function () {
                    var b = this;
                    return b! == document && (a.event.add(document, c + ". " + a.guid, function () {
                        a.event.trigger(c, Array.prototype.slice.call(argumentos, 1), b, !0)
                    }), a._data(this, c, a.guid++)), !1
                },
                desmontaje: function () {
                    return this! == document && a.event.remove(document, c + "." + a._data(this, c)), !1
                }
            }
        }), a.event.special.ready = {
            setup: function () {
                this === document && d("el evento 'ready' está en desuso")
            }
        };
        var M = a.fn.andSelf || a.fn.addBack,
            N = a.fn.find;
        if (a.fn.andSelf = function () {
                return d("jQuery.fn.andSelf () reemplazado por jQuery.fn.addBack ()"), M.apply(esto, argumentos)
            }, a.fn.find = function (a) {
                var b = N.apply(esto, argumentos);
                devuelve b.context = this.context, b.selector = this.selector ? this.selector + "" + a : a, b
            }, a.Callbacks) {
            var O = a.Diferido,
                P = [
                    ["resolver", "hecho", a.Callbacks("una vez memoria"), a.Callbacks("una vez memoria"), "resuelto"],
                    ["rechazar", "fallar ", a.Callbacks(" una vez memoria "), a.Callbacks(" una vez memoria "), " rechazado "],
                    [" notificar ", "progreso", a.Callbacks("memoria"), a.Callbacks("memoria")]
                ];
            a.Deferred = function (b) {
                var c = O(),
                    e = c.promise();
                return c.pipe = e.pipe = function () {
                    var b = argumentos;
                    return d("deferred.pipe () está en desuso"), a.Deferred(function (d) {
                        a.each(P, function (f, g) {
                            var h = a.isFunction(b[f])​​ && b[f];
                            c[g[1]](function () {
                                var b = h && h.apply(esto, argumentos);
                                b && a.isFunction(b.promise) ? b.promise().done(d.resolve).fail(d.reject).progress(d.notify) : d[g[0] + "With"](this === e ? d.promise() : esto, h ? [b] : argumentos)
                            })
                        }), b = nulo
                    }).promise()
                }, c.isResolved = function () {
                    return d("deferred.isResolved está en desuso"), " resuelto " === c.state()
                }, c.isRejected = function () {
                    return d(" deferred.isRejected es obsoleto "), " rechazado " === c.state()
                }, b && b.call(c, c), c
            }
        }
    }(jQuery, ventana);
Callbacks("memoria"), a.Callbacks("memoria")]];
a.Deferred = function (b) {
    var c = O(),
        e = c.promise();
    return c.pipe = e.pipe = function () {
        var b = argumentos;
        return d("deferred.pipe () está en desuso"), a.Deferred(function (d) {
            a.each(P, function (f, g) {
                var h = a.isFunction(b[f])​​ && b[f];
                c[g[1]](function () {
                    var b = h && h.apply(esto, argumentos);
                    b && a.isFunction(b.promise) ? b.promise().done(d.resolve).fail(d.reject).progress(d.notify) : d[g[0] + "With"](this === e ? d.promise() : this, h ? [b] : argumentos)
                })
            }), b = nulo
        }).promise()
    }, c.isResolved = function () {
        return d("deferred.isResolved está en desuso"), "resuelto" === c.state()
    }, c.isRejected = function () {
        return d("diferido.isRejected está en desuso"), "rechazado" === c.state()
    }, b && b.call(c, c), c
}
}
}(jQuery, ventana);
Callbacks("memoria"), a.Callbacks("memoria")]];
a.Deferred = function (b) {
    var c = O(),
        e = c.promise();
    return c.pipe = e.pipe = function () {
        var b = argumentos;
        return d("deferred.pipe () está en desuso"), a.Deferred(function (d) {
            a.each(P, function (f, g) {
                var h = a.isFunction(b[f])​​ && b[f];
                c[g[1]](function () {
                    var b = h && h.apply(esto, argumentos);
                    b && a.isFunction(b.promise) ? b.promise().done(d.resolve).fail(d.reject).progress(d.notify) : d[g[0] + "With"](this === e ? d.promise() : this, h ? [b] : argumentos)
                })
            }), b = nulo
        }).promise()
    }, c.isResolved = function () {
        return d("deferred.isResolved está en desuso"), "resuelto" === c.state()
    }, c.isRejected = function () {
        return d("diferido.isRejected está en desuso"), "rechazado" === c.state()
    }, b && b.call(c, c), c
}
}
}(jQuery, ventana);
Callbacks("memoria")]];
a.Deferred = function (b) {
    var c = O(),
        e = c.promise();
    return c.pipe = e.pipe = function () {
        var b = argumentos;
        return d("deferred.pipe () está en desuso"), a.Deferred(function (d) {
            a.each(P, function (f, g) {
                var h = a.isFunction(b[f])​​ && b[f];
                c[g[1]](function () {
                    var b = h && h.apply(esto, argumentos);
                    b && a.isFunction(b.promise) ? b.promise().done(d.resolve).fail(d.reject).progress(d.notify) : d[g[0] + "With"](this === e ? d.promise() : this, h ? [b] : argumentos)
                })
            }), b = nulo
        }).promise()
    }, c.isResolved = function () {
        return d("deferred.isResolved está en desuso"), "resuelto" === c.state()
    }, c.isRejected = función() {
        return d("deferred.isRejected está en desuso"), "rechazado" === c.state()
    }, b && b.call(c, c), c
}
}
}(jQuery, ventana);
Callbacks("memoria")]];
a.Deferred = function (b) {
    var c = O(),
        e = c.promise();
    return c.pipe = e.pipe = function () {
        var b = argumentos;
        return d("deferred.pipe () está en desuso"), a.Deferred(function (d) {
            a.each(P, function (f, g) {
                var h = a.isFunction(b[f])​​ && b[f];
                c[g[1]](function () {
                    var b = h && h.apply(esto, argumentos);
                    b && a.isFunction(b.promise) ? b.promise().done(d.resolve).fail(d.reject).progress(d.notify) : d[g[0] + "With"](this === e ? d.promise() : this, h ? [b] : argumentos)
                })
            }), b = nulo
        }).promise()
    }, c.isResolved = function () {
        return d("deferred.isResolved está en desuso"), "resuelto" === c.state()
    }, c.isRejected = función() {
        return d("deferred.isRejected está en desuso"), "rechazado" === c.state()
    }, b && b.call(c, c), c
}
}
}(jQuery, ventana);
pipe = e.pipe = function () {
    var b = argumentos;
    return d("deferred.pipe () está en desuso"), a.Deferred(function (d) {
        a.each(P, function (f, g) {
            var h = a.isFunction(b[f])​​ && b[f];
            c[g[1]](function () {
                var b = h && h.apply(esto, argumentos);
                b && a.isFunction(b.promise) ? b.promise().done(d.resolve).fail(d.reject).progress(d.notify) : d[g[0] + "With"](this === e ? d.promise() : esto, h ? [b] : argumentos)
            })
        }), b = nulo
    }).promise()
}, c.isResolved = function () {
    return d("deferred.isResolved está en desuso"), "resuelto " === c.state()
}, c.isRejected = function () {
    return d(" deferred.isRejected es obsoleto "), " rechazado " === c.state()
}, b && b.call(c, c), c
}
}
}(jQuery, ventana);
pipe = e.pipe = function () {
    var b = argumentos;
    return d("deferred.pipe () está en desuso"), a.Deferred(function (d) {
        a.each(P, function (f, g) {
            var h = a.isFunction(b[f])​​ && b[f];
            c[g[1]](function () {
                var b = h && h.apply(esto, argumentos);
                b && a.isFunction(b.promise) ? b.promise().done(d.resolve).fail(d.reject).progress(d.notify) : d[g[0] + "With"](this === e ? d.promise() : esto, h ? [b] : argumentos)
            })
        }), b = nulo
    }).promise()
}, c.isResolved = function () {
    return d("deferred.isResolved está en desuso"), "resuelto " === c.state()
}, c.isRejected = function () {
    return d(" deferred.isRejected es obsoleto "), " rechazado " === c.state()
}, b && b.call(c, c), c
}
}
}(jQuery, ventana);
isFunction(b[f])​​ && b[f];
c[g[1]](function () {
var b = h && h.apply(esto, argumentos);
b && a.isFunction(b.promise) ? b.promise().done(d.resolve).fail(d.reject).progress(d.notify) : d[g[0] + "With"](this === e ? d.promise() : this, h ? [b] : argumentos)
})
}), b = nulo
}).promise()
}, c.isResolved = function () {
    return d("deferred.isResolved está en desuso"), "resuelto" === c.state()
}, c.isRejected = function () {
    return d("deferred.isRejected es obsoleto"), "rechazado" === c.state()
}, b && b.call(c, c), c
}
}
}(jQuery, ventana);
isFunction(b[f])​​ && b[f];
c[g[1]](function () {
var b = h && h.apply(esto, argumentos);
b && a.isFunction(b.promise) ? b.promise().done(d.resolve).fail(d.reject).progress(d.notify) : d[g[0] + "With"](this === e ? d.promise() : this, h ? [b] : argumentos)
})
}), b = nulo
}).promise()
}, c.isResolved = function () {
    return d("deferred.isResolved está en desuso"), "resuelto" === c.state()
}, c.isRejected = function () {
    return d("deferred.isRejected es obsoleto"), "rechazado" === c.state()
}, b && b.call(c, c), c
}
}
}(jQuery, ventana);
isResolved está en desuso "),"
resuelto "=== c.state ()}, c.isRejected = function () {return d ("
deferred.isRejected está en desuso "),"
rechazado "=== c.state () }, b && b.call (c, c), c}}} (jQuery, ventana);isResolved está en desuso "), " resuelto " === c.state()
}, c.isRejected = function () {
    return d(" deferred.isRejected está en desuso "), " rechazado " === c.state()
}, b && b.call(c, c), c
}
}
}(jQuery, ventana);