import app from 'flarum/forum/app';
import Component, { type ComponentAttrs } from 'flarum/common/Component';
import Icon from 'flarum/common/components/Icon';
import Tooltip from 'flarum/common/components/Tooltip';
import extractText from 'flarum/common/utils/extractText';
import type Post from 'flarum/common/models/Post';

export interface PostedOnMeta {
  os: { name: string; version: string | null; family: string | null } | null;
  client: { name: string; version: string | null } | null;
  device: { type: string | null; brand: string | null; model: string | null } | null;
}

export interface PostedOnAttrs extends ComponentAttrs {
  post: Post;
}

// Keyed by OS name or family. Older posts only have a label, such as "Windows 10" or "iPhone".
const OS_ICONS: Record<string, string> = {
  Windows: 'fab fa-windows',
  macOS: 'fab fa-apple',
  Mac: 'fab fa-apple',
  iOS: 'fab fa-apple',
  iPhone: 'fab fa-apple',
  iPad: 'fab fa-apple',
  Android: 'fab fa-android',
  Pixel: 'fab fa-android',
  Ubuntu: 'fab fa-ubuntu',
  Linux: 'fab fa-linux',
  'GNU/Linux': 'fab fa-linux',
  'Chrome OS': 'fab fa-chrome',
  BlackBerry: 'fab fa-blackberry',
  Mobile: 'fas fa-mobile-screen-button',
};

function withVersion(name: string, version: string | null): string {
  return version ? `${name} ${version}` : name;
}

function trans(key: string, params: Record<string, string> = {}): string {
  return extractText(app.translator.trans(`datlechin-posted-on.forum.post.${key}`, params));
}

export default class PostedOn extends Component<PostedOnAttrs> {
  view() {
    const meta = this.attrs.post.postedOnMeta();
    const legacy = this.attrs.post.postedOn() || '';

    const os = meta?.os ? withVersion(meta.os.name, meta.os.version) : null;
    const client = meta?.client ? withVersion(meta.client.name, meta.client.version) : null;
    const device = meta?.device?.type ? this.deviceLabel(meta.device.type, meta.device.brand, meta.device.model) : null;

    let label = legacy;
    let tooltip = trans('posted_on_text', { posted_on: legacy });

    if (meta) {
      label = app.forum.attribute('postedOnDisplayMode') === 'os_browser' && os && client ? `${os} · ${client}` : os || client || '';
      tooltip = [
        os && `${trans('tooltip.os')}: ${os}`,
        client && `${trans('tooltip.client')}: ${client}`,
        device && `${trans('tooltip.device')}: ${device}`,
      ]
        .filter(Boolean)
        .join('\n');
    }

    return (
      <Tooltip text={tooltip}>
        <span className="PostedOn">
          <Icon name={this.icon(meta, legacy)} />
          <span className="PostedOn-text">{label}</span>
        </span>
      </Tooltip>
    );
  }

  icon(meta: PostedOnMeta | null | undefined, legacy: string): string {
    if (meta?.os) {
      return OS_ICONS[meta.os.name] || OS_ICONS[meta.os.family || ''] || 'fas fa-globe';
    }

    const prefix = Object.keys(OS_ICONS).find((name) => legacy.startsWith(name));

    return prefix ? OS_ICONS[prefix] : 'fas fa-globe';
  }

  deviceLabel(type: string, brand: string | null, model: string | null): string {
    const name = extractText(app.translator.trans(`datlechin-posted-on.forum.device_types.${type.replace(/ /g, '_')}`));

    return [name, [brand, model].filter(Boolean).join(' ')].filter(Boolean).join(' · ');
  }
}
