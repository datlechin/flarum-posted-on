import app from 'flarum/forum/app';
import { extend } from 'flarum/common/extend';
import Switch from 'flarum/common/components/Switch';
import type CommentPost from 'flarum/forum/components/CommentPost';
import type SettingsPage from 'flarum/forum/components/SettingsPage';
import type ItemList from 'flarum/common/utils/ItemList';
import type Mithril from 'mithril';

import PostedOn from './components/PostedOn';

export { default as extend } from './extend';

app.initializers.add('datlechin-posted-on', () => {
  extend('flarum/forum/components/CommentPost', 'headerItems', function (this: CommentPost, items: ItemList<Mithril.Children>) {
    const post = this.attrs.post;

    if (post.postedOnMeta() || post.postedOn()) {
      items.add('postedOn', <PostedOn post={post} />);
    }
  });

  extend('flarum/forum/components/SettingsPage', 'privacyItems', function (this: SettingsPage, items: ItemList<Mithril.Children>) {
    const user = this.user!;

    items.add(
      'disclosePostedOn',
      <Switch
        state={user.disclosePostedOn()}
        loading={this.disclosePostedOnLoading}
        onchange={(value: boolean) => {
          this.disclosePostedOnLoading = true;

          user.save({ disclosePostedOn: value }).finally(() => {
            this.disclosePostedOnLoading = false;
            m.redraw();
          });
        }}
      >
        {app.translator.trans('datlechin-posted-on.forum.settings.privacy_disclose_posted_on_label')}
      </Switch>
    );
  });
});
