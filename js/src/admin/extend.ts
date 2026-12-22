import app from 'flarum/admin/app';
import Extend from 'flarum/common/extenders';

export default [
  new Extend.Admin().setting(() => ({
    setting: 'datlechin-posted-on.display_mode',
    type: 'select',
    label: app.translator.trans('datlechin-posted-on.admin.settings.display_mode_label'),
    help: app.translator.trans('datlechin-posted-on.admin.settings.display_mode_text'),
    options: {
      os_only: app.translator.trans('datlechin-posted-on.admin.settings.display_mode_os_only'),
      os_browser: app.translator.trans('datlechin-posted-on.admin.settings.display_mode_os_browser'),
    },
    default: 'os_only',
  })),
];
