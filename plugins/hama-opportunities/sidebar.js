(() => {
  const { PluginSidebar: e } = wp.editPost,
    { PanelBody: t, TextControl: r } = wp.components,
    { useSelect: a, useDispatch: n } = wp.data,
    { Fragment: o, createElement: i } = wp.element,
    { registerPlugin: p } = wp.plugins;
  p("hama-opportunities-sidebar", {
    render: () => {
      const o = a((e) => e("core/editor").getEditedPostAttribute("meta")),
        { editPost: p } = n("core/editor"),
        l = (e, t) => {
          p({ meta: { ...o, [e]: t } });
        };
      return i(
        e,
        {
          name: "hama-opportunities-sidebar",
          title: "فرص العمل",
          icon: "businessperson",
        },
        Array.from({ length: 3 }, (e, a) => {
          const n = a + 1,
            p = o[`opportunity_${n}_sector_title`] || "",
            s = o[`opportunity_${n}_paragraph_1`] || "",
            u = o[`opportunity_${n}_paragraph_2`] || "";
          return i(
            t,
            { title: `القطاع ${n}`, initialOpen: !1, key: n },
            i(r, {
              label: "عنوان القطاع",
              value: p,
              onChange: (e) => l(`opportunity_${n}_sector_title`, e),
            }),
            i(r, {
              label: "الفقرة الأولى",
              value: s,
              onChange: (e) => l(`opportunity_${n}_paragraph_1`, e),
              multiline: !0,
            }),
            i(r, {
              label: "الفقرة الثانية",
              value: u,
              onChange: (e) => l(`opportunity_${n}_paragraph_2`, e),
              multiline: !0,
            })
          );
        })
      );
    },
  });
})();
