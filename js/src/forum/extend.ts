import Extend from 'flarum/common/extenders';
import Post from 'flarum/common/models/Post';
import User from 'flarum/common/models/User';

import type { PostedOnMeta } from './components/PostedOn';

export default [
  new Extend.Model(Post).attribute<string | null>('postedOn').attribute<PostedOnMeta | null>('postedOnMeta'),

  new Extend.Model(User).attribute<boolean>('disclosePostedOn'),
];
