import Component, { type ComponentAttrs } from 'flarum/common/Component';
import type Post from 'flarum/common/models/Post';
export interface PostedOnMeta {
    os: {
        name: string;
        version: string | null;
        family: string | null;
    } | null;
    client: {
        name: string;
        version: string | null;
    } | null;
    device: {
        type: string | null;
        brand: string | null;
        model: string | null;
    } | null;
}
export interface PostedOnAttrs extends ComponentAttrs {
    post: Post;
}
export default class PostedOn extends Component<PostedOnAttrs> {
    view(): JSX.Element;
    icon(meta: PostedOnMeta | null | undefined, legacy: string): string;
    deviceLabel(type: string, brand: string | null, model: string | null): string;
}
