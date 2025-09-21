(() => {
  const { PluginSidebar: e } = wp.editPost,
    { PanelBody: t, TextControl: n, Button: l } = wp.components,
    { MediaUpload: i, MediaUploadCheck: a } = wp.blockEditor,
    { useSelect: r, useDispatch: m } = wp.data,
    { Fragment: c } = wp.element,
    { registerPlugin: o } = wp.plugins;
  o("hama-services-sidebar", {
    render: () => {
      const o = r((e) => e("core/editor").getEditedPostAttribute("meta")),
        { editPost: d } = m("core/editor"),
        p = (e, t) => {
          d({ meta: { ...o, [e]: t } });
        };
      return wp.element.createElement(
        e,
        {
          name: "hama-services-sidebar",
          title: "خدمات حماة",
          icon: "admin-site",
        },
        Array.from({ length: 6 }, (e, r) =>
          ((e) => {
            const r = `hama_service_${e}`,
              m = o[`${r}_title`] || "",
              d = o[`${r}_description`] || "",
              s = o[`${r}_image`] || "";
            return wp.element.createElement(c, {}, [
              wp.element.createElement(t, {
                title: `الخدمة ${e}`,
                initialOpen: !1,
                children: [
                  wp.element.createElement(n, {
                    label: "العنوان",
                    value: m,
                    onChange: (e) => p(`${r}_title`, e),
                  }),
                  wp.element.createElement(n, {
                    label: "الوصف",
                    value: d,
                    onChange: (e) => p(`${r}_description`, e),
                  }),
                  wp.element.createElement(a, {
                    children: wp.element.createElement(i, {
                      onSelect: (e) => p(`${r}_image`, e.url),
                      allowedTypes: ["image"],
                      render: ({ open: e }) =>
                        wp.element.createElement(l, {
                          onClick: e,
                          isSecondary: !0,
                          children: "اختيار صورة",
                        }),
                    }),
                  }),
                  s &&
                    wp.element.createElement("img", {
                      src: s,
                      style: { marginTop: "10px", width: "100%" },
                    }),
                ],
              }),
            ]);
          })(r + 1)
        )
      );
    },
    icon: "admin-site",
  });
})();
